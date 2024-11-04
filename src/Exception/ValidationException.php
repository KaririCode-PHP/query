<?php

declare(strict_types=1);

namespace KaririCode\Query\Exceptions;

class ValidationException extends QueryException
{
    private const CODE_INVALID_PARAMETERS = 1901;
    private const CODE_INVALID_EXPRESSION = 1902;
    private const CODE_INVALID_CRITERIA = 1903;

    public static function invalidParameters(array $errors): static
    {
        return self::createException(
            self::CODE_INVALID_PARAMETERS,
            'INVALID_PARAMETERS',
            'The provided parameters are invalid.'
        );
    }

    public static function invalidExpression(string $expression, string $reason): static
    {
        return self::createException(
            self::CODE_INVALID_EXPRESSION,
            'INVALID_EXPRESSION',
            "Invalid expression [{$expression}]: {$reason}"
        );
    }

    public static function invalidCriteria(string $message, array $errors = []): static
    {
        return self::createException(
            self::CODE_INVALID_CRITERIA,
            'INVALID_CRITERIA',
            $message,
        );
    }
}
