<?php

declare(strict_types=1);

namespace KaririCode\Query\Expression\Node;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Contract\Expression;

final class ComplexExpression implements Expression
{
    public function __construct(
        private readonly Expression $select,
        private readonly Expression $table,
        private readonly array $joins,
        private readonly ?Expression $where,
        private readonly ?Expression $groupBy,
        private readonly ?Expression $having,
        private readonly ?Expression $orderBy,
        private readonly array $fields = []
    ) {
    }

    public function accept(Dialect $dialect): string
    {
        $parts = [];

        // SELECT
        $parts[] = $this->select->accept($dialect);

        // Campos adicionais (agregações e funções de janela)
        if (!empty($this->fields)) {
            $fields = array_map(
                fn (Expression $exp) => $exp->accept($dialect),
                $this->fields
            );
            $parts[0] .= ', ' . implode(', ', $fields);
        }

        // FROM
        $parts[] = 'FROM ' . $this->table->accept($dialect);

        // JOINs
        foreach ($this->joins as $join) {
            $parts[] = $join->accept($dialect);
        }

        // WHERE
        if ($this->where) {
            $parts[] = $this->where->accept($dialect);
        }

        // GROUP BY
        if ($this->groupBy) {
            $parts[] = $this->groupBy->accept($dialect);
        }

        // HAVING
        if ($this->having) {
            $parts[] = $this->having->accept($dialect);
        }

        // ORDER BY
        if ($this->orderBy) {
            $parts[] = $this->orderBy->accept($dialect);
        }

        return implode(' ', $parts);
    }

    public function getBindings(): array
    {
        $bindings = [];

        // Coleta bindings de todas as expressões
        $bindings = array_merge(
            $bindings,
            $this->select->getBindings(),
            $this->table->getBindings()
        );

        foreach ($this->joins as $join) {
            $bindings = array_merge($bindings, $join->getBindings());
        }

        if ($this->where) {
            $bindings = array_merge($bindings, $this->where->getBindings());
        }

        if ($this->groupBy) {
            $bindings = array_merge($bindings, $this->groupBy->getBindings());
        }

        if ($this->having) {
            $bindings = array_merge($bindings, $this->having->getBindings());
        }

        if ($this->orderBy) {
            $bindings = array_merge($bindings, $this->orderBy->getBindings());
        }

        foreach ($this->fields as $field) {
            $bindings = array_merge($bindings, $field->getBindings());
        }

        return $bindings;
    }
}
