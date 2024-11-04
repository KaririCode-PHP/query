<?php

declare(strict_types=1);

namespace KaririCode\Query\Exceptions;

class ExpressionException extends QueryException
{
    private const CODE_INVALID_OPERATOR = 1601;
    private const CODE_INVALID_COMPARISON = 1602;
    private const CODE_INCOMPATIBLE_TYPES = 1603;

    public static function invalidOperator(string $operator): static
    {
        return self::createException(
            self::CODE_INVALID_OPERATOR,
            'INVALID_OPERATOR',
            "Invalid operator: {$operator}"
        );
    }

    public static function invalidComparison(string $field, mixed $value): static
    {
        return self::createException(
            self::CODE_INVALID_COMPARISON,
            'INVALID_COMPARISON',
            "Invalid comparison for field [{$field}]"
        );
    }

    public static function incompatibleTypes(string $operation, array $types): static
    {
        return self::createException(
            self::CODE_INCOMPATIBLE_TYPES,
            'INCOMPATIBLE_TYPES',
            "Incompatible types for operation [{$operation}]"
        );
    }
}
