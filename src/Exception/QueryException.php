<?php

declare(strict_types=1);

namespace KaririCode\Query\Exceptions;

use KaririCode\Exception\AbstractException;

class QueryException extends AbstractException
{
    private const CODE_INVALID_QUERY = 1501;
    private const CODE_EXECUTION_ERROR = 1502;
    private const CODE_MISSING_ATTRIBUTE = 1503;

    public static function invalidQuery(string $reason, array $context = []): self
    {
        return self::createException(
            self::CODE_INVALID_QUERY,
            'INVALID_QUERY',
            "Invalid query: {$reason}"
        );
    }

    public static function executionError(string $error, array $context = []): self
    {
        return self::createException(
            self::CODE_EXECUTION_ERROR,
            'EXECUTION_ERROR',
            "Query execution failed: {$error}"
        );
    }

    public static function missingAttribute(string $class, string $attribute): self
    {
        return self::createException(
            self::CODE_MISSING_ATTRIBUTE,
            'MISSING_ATTRIBUTE',
            "Missing required attribute [{$attribute}] on class [{$class}]"
        );
    }
}
