<?php

declare(strict_types=1);

namespace KaririCode\Query\Database\Dialect\Trait;

trait BasicDialectTrait
{
    public function formatValue(mixed $value): string
    {
        return match (true) {
            is_bool($value) => $this->formatBoolean($value),
            $value instanceof \DateTimeInterface => $this->formatDate($value),
            is_array($value) => $this->formatArray($value),
            is_null($value) => 'NULL',
            default => (string) $value
        };
    }

    public function alias(string $expression, string $alias): string
    {
        return "$expression AS " . $this->quoteIdentifier($alias);
    }
}
