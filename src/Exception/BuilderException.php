<?php

declare(strict_types=1);

namespace KaririCode\Query\Exceptions;

class BuilderException extends QueryException
{
    private const CODE_INVALID_STATE = 1401;
    private const CODE_MISSING_REQUIRED_PART = 1402;
    private const CODE_INVALID_OPERATION = 1403;

    public static function invalidState(string $reason): static
    {
        return self::createException(
            self::CODE_INVALID_STATE,
            'INVALID_STATE',
            "Invalid builder state: {$reason}"
        );
    }

    public static function missingRequired(string $part): static
    {
        return self::createException(
            self::CODE_MISSING_REQUIRED_PART,
            'MISSING_REQUIRED_PART',
            "Missing required query part: {$part}"
        );
    }

    public static function invalidOperation(string $operation): static
    {
        return self::createException(
            self::CODE_INVALID_OPERATION,
            'INVALID_OPERATION',
            "Invalid operation: {$operation}"
        );
    }
}
