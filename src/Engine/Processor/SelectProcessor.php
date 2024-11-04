<?php

declare(strict_types=1);

namespace KaririCode\Query\Engine\Processor;

use KaririCode\Query\Attribute\Aggregate;
use KaririCode\Query\Attribute\GroupBy;
use KaririCode\Query\Attribute\Having;
use KaririCode\Query\Attribute\Join;
use KaririCode\Query\Attribute\OrderBy;
use KaririCode\Query\Attribute\Select;
use KaririCode\Query\Attribute\Table;
use KaririCode\Query\Attribute\Where;
use KaririCode\Query\Attribute\Window as WindowAttribute;
use KaririCode\Query\Contract\AttributeReader;
use KaririCode\Query\Contract\Expression;
use KaririCode\Query\Contract\Processor;
use KaririCode\Query\Exceptions\QueryException;
use KaririCode\Query\Expression\Node\Aggregate as AggregateExpression;
use KaririCode\Query\Expression\Node\GroupBy as GroupByExpression;
use KaririCode\Query\Expression\Node\Having as HavingExpression;
use KaririCode\Query\Expression\Node\Join as JoinExpression;
use KaririCode\Query\Expression\Node\OrderBy as OrderByExpression;
use KaririCode\Query\Expression\Node\Select as SelectExpression;
use KaririCode\Query\Expression\Node\Table as TableExpression;
use KaririCode\Query\Expression\Node\Where as WhereExpression;
use KaririCode\Query\Expression\Node\Window as WindowExpression;

final class SelectProcessor implements Processor
{
    public function __construct(
        private readonly AttributeReader $reader
    ) {
    }

    public function process(array $attributes): Expression
    {
        // Extrai os atributos obrigatórios
        $table = $this->reader->getAttribute($attributes, Table::class);
        if (!$table) {
            throw QueryException::missingAttribute('Query', 'Table');
        }

        // Cria expressão da tabela
        $tableExp = new TableExpression($table->name, $table->alias);

        // Processa campos do SELECT
        $select = $this->processSelect($attributes);

        // Processa JOINs
        $joins = $this->processJoins($attributes);

        // Processa WHERE
        $where = $this->processWhere($attributes);

        // Processa GROUP BY
        $groupBy = $this->processGroupBy($attributes);

        // Processa HAVING
        $having = $this->processHaving($attributes);

        // Processa ORDER BY
        $orderBy = $this->processOrderBy($attributes);

        // Processa agregações e funções de janela
        $fields = $this->processFields($attributes);

        // Retorna a expressão completa
        return new ComplexExpression(
            select: $select,
            table: $tableExp,
            joins: $joins,
            where: $where,
            groupBy: $groupBy,
            having: $having,
            orderBy: $orderBy,
            fields: $fields
        );
    }

    private function processSelect(array $attributes): Expression
    {
        $select = $this->reader->getAttribute($attributes, Select::class);

        return new SelectExpression($select?->fields ?? ['*'], $select?->distinct ?? false);
    }

    private function processJoins(array $attributes): array
    {
        $joins = $this->reader->getAttributes($attributes, Join::class);

        return array_map(
            fn (Join $join) => new JoinExpression(
                $join->table,
                $join->condition,
                $join->type
            ),
            $joins
        );
    }

    private function processWhere(array $attributes): ?Expression
    {
        $where = $this->reader->getAttribute($attributes, Where::class);

        return $where ? new WhereExpression($where->condition, $where->boolean) : null;
    }

    private function processGroupBy(array $attributes): ?Expression
    {
        $groupBy = $this->reader->getAttribute($attributes, GroupBy::class);

        return $groupBy ? new GroupByExpression($groupBy->fields) : null;
    }

    private function processHaving(array $attributes): ?Expression
    {
        $having = $this->reader->getAttribute($attributes, Having::class);

        return $having ? new HavingExpression($having->condition, $having->boolean) : null;
    }

    private function processOrderBy(array $attributes): ?Expression
    {
        $orderBy = $this->reader->getAttribute($attributes, OrderBy::class);

        return $orderBy ? new OrderByExpression($orderBy->fields) : null;
    }

    private function processFields(array $attributes): array
    {
        $fields = [];

        // Processa agregações
        foreach ($this->reader->getAttributes($attributes, Aggregate::class) as $agg) {
            $fields[] = new AggregateExpression(
                $agg->function,
                $agg->field,
                $agg->alias,
                $agg->filter
            );
        }

        // Processa funções de janela
        foreach ($this->reader->getAttributes($attributes, WindowAttribute::class) as $window) {
            $fields[] = new WindowExpression(
                $window->function,
                $window->field,
                $window->partition,
                $window->orderBy,
                $window->frame,
                $window->alias
            );
        }

        return $fields;
    }

    public function execute(string $sql, array $params): array
    {
        throw new \RuntimeException('Method execute() must be implemented by concrete class');
    }
}
