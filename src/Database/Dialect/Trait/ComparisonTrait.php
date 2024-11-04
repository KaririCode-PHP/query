<?php

declare(strict_types=1);

namespace KaririCode\Query\Database\Dialect\Trait;

trait ComparisonTrait
{
    public function compileComparison(
        string $field,
        string $operator,
        mixed $value,
        ?string $paramName = null
    ): string {
        $field = $this->quoteIdentifier($field);
        $paramName = $paramName ?? str_replace('.', '_', $field);

        if (null === $value) {
            return match ($operator) {
                '=' => "$field IS NULL",
                '!=' => "$field IS NOT NULL",
                default => throw new \InvalidArgumentException("Invalid null comparison operator: $operator")
            };
        }

        if (is_array($value)) {
            $params = array_map(
                fn ($i) => ":{$paramName}_{$i}",
                range(1, count($value))
            );

            return "$field $operator (" . implode(', ', $params) . ')';
        }

        return "$field $operator :$paramName";
    }

    public function compileLogical(array $expressions, string $operator): string
    {
        return '(' . implode(" $operator ", $expressions) . ')';
    }
}
