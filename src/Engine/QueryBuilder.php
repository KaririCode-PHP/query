<?php

declare(strict_types=1);

namespace KaririCode\Query\Core\Engine;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Contract\Expression;
use KaririCode\Query\Contract\QueryBuilder as QueryBuilderContract;
use KaririCode\Query\Exceptions\BuilderException;
use KaririCode\Query\Expression\Node\Comparison;
use KaririCode\Query\Expression\Node\Raw;
use KaririCode\Query\Expression\Node\Window;

final class QueryBuilder implements QueryBuilderContract
{
    private array $fields = ['*'];
    private ?string $table = null;
    private ?string $tableAlias = null;
    private array $joins = [];
    private array $wheres = [];
    private array $havings = [];
    private array $groupBy = [];
    private array $orderBy = [];
    private ?int $limit = null;
    private ?int $offset = null;
    private array $unions = [];
    private array $withs = [];
    private array $windows = [];
    private bool $distinct = false;
    private array $distinctOn = [];
    private bool $forUpdate = false;
    private array $lockTables = [];
    private array $useIndexes = [];
    private array $bindings = [];

    public function __construct(
        private readonly Dialect $dialect
    ) {
    }

    public function select(array|string $fields = ['*']): self
    {
        $clone = clone $this;
        $clone->fields = is_array($fields) ? $fields : [$fields];

        return $clone;
    }

    public function from(string $table, ?string $alias = null): self
    {
        $clone = clone $this;
        $clone->table = $table;
        $clone->tableAlias = $alias;

        return $clone;
    }

    public function join(string $table, string|Expression $condition, string $type = 'INNER'): self
    {
        $clone = clone $this;
        $clone->joins[] = [
            'type' => strtoupper($type),
            'table' => $table,
            'condition' => $condition instanceof Expression
                ? $condition->accept($this->dialect)
                : $condition,
        ];

        if ($condition instanceof Expression) {
            $clone->bindings = array_merge($clone->bindings, $condition->getBindings());
        }

        return $clone;
    }

    public function leftJoin(string $table, string|Expression $condition): self
    {
        return $this->join($table, $condition, 'LEFT');
    }

    public function rightJoin(string $table, string|Expression $condition): self
    {
        return $this->join($table, $condition, 'RIGHT');
    }

    public function where(string|Expression $condition, string $boolean = 'AND'): self
    {
        $clone = clone $this;
        $clone->wheres[] = [
            'boolean' => $boolean,
            'condition' => $condition instanceof Expression
                ? $condition->accept($this->dialect)
                : $condition,
        ];

        if ($condition instanceof Expression) {
            $clone->bindings = array_merge($clone->bindings, $condition->getBindings());
        }

        return $clone;
    }

    public function orWhere(string|Expression $condition): self
    {
        return $this->where($condition, 'OR');
    }

    public function whereIn(string $column, array $values): self
    {
        return $this->where(new Comparison($column, 'IN', $values));
    }

    public function whereBetween(string $column, mixed $start, mixed $end): self
    {
        return $this->where(
            new Raw(
                "{$this->dialect->quoteIdentifier($column)} BETWEEN ? AND ?",
                [$start, $end]
            )
        );
    }

    public function groupBy(array|string $fields): self
    {
        $clone = clone $this;
        $clone->groupBy = is_array($fields) ? $fields : [$fields];

        return $clone;
    }

    public function having(string|Expression $condition, string $boolean = 'AND'): self
    {
        $clone = clone $this;
        $clone->havings[] = [
            'boolean' => $boolean,
            'condition' => $condition instanceof Expression
                ? $condition->accept($this->dialect)
                : $condition,
        ];

        if ($condition instanceof Expression) {
            $clone->bindings = array_merge($clone->bindings, $condition->getBindings());
        }

        return $clone;
    }

    public function orderBy(string|array $column, ?string $direction = 'ASC'): self
    {
        $clone = clone $this;

        if (is_array($column)) {
            foreach ($column as $col => $dir) {
                $clone->orderBy[] = $this->dialect->compileOrderBy($col, $dir);
            }
        } else {
            $clone->orderBy[] = $this->dialect->compileOrderBy($column, $direction);
        }

        return $clone;
    }

    public function limit(int $limit): self
    {
        $clone = clone $this;
        $clone->limit = $limit;

        return $clone;
    }

    public function offset(int $offset): self
    {
        $clone = clone $this;
        $clone->offset = $offset;

        return $clone;
    }

    public function union(QueryBuilderContract $query, bool $all = false): self
    {
        $clone = clone $this;
        $clone->unions[] = [
            'query' => $query,
            'all' => $all,
        ];

        return $clone;
    }

    public function unionAll(QueryBuilderContract $query): self
    {
        return $this->union($query, true);
    }

    public function with(string $name, callable $callback): self
    {
        $clone = clone $this;
        $query = new self($this->dialect);
        $callback($query);
        $clone->withs[$name] = $query;

        return $clone;
    }

    public function window(string $name, callable|Window $window): self
    {
        $clone = clone $this;

        if (is_callable($window)) {
            $windowObj = new Window('', '');
            $window($windowObj);
            $clone->windows[$name] = $windowObj;
        } else {
            $clone->windows[$name] = $window;
        }

        return $clone;
    }

    public function distinct(bool $distinct = true): self
    {
        $clone = clone $this;
        $clone->distinct = $distinct;

        return $clone;
    }

    public function distinctOn(array $fields): self
    {
        if (!$this->dialect->supportsDistinctOn()) {
            throw BuilderException::invalidOperation('DISTINCT ON not supported by this dialect');
        }

        $clone = clone $this;
        $clone->distinctOn = $fields;

        return $clone;
    }

    public function forUpdate(array $tables = []): self
    {
        $clone = clone $this;
        $clone->forUpdate = true;
        $clone->lockTables = $tables;

        return $clone;
    }

    public function useIndex(string|array $indexes): self
    {
        $clone = clone $this;
        $clone->useIndexes = is_array($indexes) ? $indexes : [$indexes];

        return $clone;
    }

    public function getBindings(): array
    {
        return $this->bindings;
    }

    public function toSql(): string
    {
        if (!$this->table) {
            throw BuilderException::missingRequired('table');
        }

        $parts = [];

        // WITH
        if ($this->withs) {
            $parts[] = $this->compileWiths();
        }

        // SELECT
        $parts[] = $this->compileSelect();

        // FROM
        $parts[] = $this->compileFrom();

        // JOINs
        if ($this->joins) {
            $parts[] = $this->compileJoins();
        }

        // WHERE
        if ($this->wheres) {
            $parts[] = $this->compileWheres();
        }

        // GROUP BY
        if ($this->groupBy) {
            $parts[] = $this->compileGroupBy();
        }

        // HAVING
        if ($this->havings) {
            $parts[] = $this->compileHaving();
        }

        // WINDOW
        if ($this->windows) {
            $parts[] = $this->compileWindows();
        }

        // UNION
        if ($this->unions) {
            $parts[] = $this->compileUnions();
        }

        // ORDER BY
        if ($this->orderBy) {
            $parts[] = 'ORDER BY ' . implode(', ', $this->orderBy);
        }

        // LIMIT & OFFSET
        $parts[] = $this->compileLimitOffset();

        // FOR UPDATE
        if ($this->forUpdate) {
            $parts[] = $this->dialect->compileLock(true, $this->lockTables);
        }

        return implode(' ', array_filter($parts));
    }

    private function compileSelect(): string
    {
        $sql = 'SELECT ';

        if ($this->distinct) {
            $sql .= $this->distinctOn
                ? $this->dialect->compileDistinct($this->distinctOn)
                : 'DISTINCT ';
        }

        return $sql . implode(', ', array_map(
            fn ($field) => $field instanceof Expression
                ? $field->accept($this->dialect)
                : $this->dialect->quoteIdentifier($field),
            $this->fields
        ));
    }

    private function compileFrom(): string
    {
        $table = $this->dialect->quoteIdentifier($this->table);

        if ($this->tableAlias) {
            $table = $this->dialect->alias($table, $this->tableAlias);
        }

        if ($this->useIndexes) {
            $table .= ' ' . $this->dialect->compileUseIndex($this->useIndexes);
        }

        return 'FROM ' . $table;
    }

    private function compileJoins(): string
    {
        return implode(' ', array_map(
            fn ($join) => sprintf(
                '%s JOIN %s ON %s',
                $join['type'],
                $this->dialect->quoteIdentifier($join['table']),
                $join['condition']
            ),
            $this->joins
        ));
    }

    private function compileWheres(): string
    {
        return 'WHERE ' . $this->compileConditions($this->wheres);
    }

    private function compileHaving(): string
    {
        return 'HAVING ' . $this->compileConditions($this->havings);
    }

    private function compileConditions(array $conditions): string
    {
        return implode(' ', array_map(
            fn ($condition, $i) => 0 === $i
                ? $condition['condition']
                : $condition['boolean'] . ' ' . $condition['condition'],
            $conditions,
            array_keys($conditions)
        ));
    }

    private function compileGroupBy(): string
    {
        return 'GROUP BY ' . implode(', ', array_map(
            fn ($field) => $this->dialect->quoteIdentifier($field),
            $this->groupBy
        ));
    }

    private function compileWiths(): string
    {
        return 'WITH ' . implode(', ', array_map(
            fn ($alias, $query) => $this->dialect->alias(
                '(' . $query->toSql() . ')',
                $alias
            ),
            array_keys($this->withs),
            $this->withs
        ));
    }

    private function compileWindows(): string
    {
        return 'WINDOW ' . implode(', ', array_map(
            fn ($name, $window) => $this->dialect->alias(
                $window->accept($this->dialect),
                $name
            ),
            array_keys($this->windows),
            $this->windows
        ));
    }

    private function compileUnions(): string
    {
        return implode(' ', array_map(
            fn ($union) => sprintf(
                '%s %s',
                $union['all'] ? 'UNION ALL' : 'UNION',
                '(' . $union['query']->toSql() . ')'
            ),
            $this->unions
        ));
    }

    private function compileLimitOffset(): ?string
    {
        if (null === $this->limit) {
            return null;
        }

        $sql = "LIMIT {$this->limit}";

        if (null !== $this->offset) {
            $sql .= " OFFSET {$this->offset}";
        }

        return $sql;
    }
}
