<?php

declare(strict_types=1);

namespace KaririCode\Query\Database\Dialect\Trait;

trait AggregateFunctionTrait
{
    public function compileAggregate(
        string $function,
        string $field,
        ?string $alias = null,
        ?string $filter = null
    ): string {
        $sql = strtoupper($function) . "($field)";

        if ($filter) {
            $sql .= " FILTER (WHERE $filter)";
        }

        if ($alias) {
            $sql .= ' AS ' . $this->quoteIdentifier($alias);
        }

        return $sql;
    }
}
