<?php

declare(strict_types=1);

namespace KaririCode\Query\Database\Dialect\Trait;

trait WindowFunctionTrait
{
    public function compileWindow(
        string $function,
        string $field,
        array $partition = [],
        array $orderBy = [],
        ?string $frame = null
    ): string {
        $sql = strtoupper($function) . "($field) OVER (";

        if ($partition) {
            $sql .= 'PARTITION BY ' . implode(', ', array_map(
                fn ($field) => $this->quoteIdentifier($field),
                $partition
            ));
        }

        if ($orderBy) {
            if ($partition) {
                $sql .= ' ';
            }
            $sql .= 'ORDER BY ' . implode(', ', array_map(
                fn ($field, $direction) => $this->quoteIdentifier($field) . " $direction",
                array_keys($orderBy),
                $orderBy
            ));
        }

        if ($frame) {
            $sql .= " $frame";
        }

        return $sql . ')';
    }
}
