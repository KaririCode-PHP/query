<?php

declare(strict_types=1);

namespace KaririCode\Query\Exceptions;

class CacheException extends QueryException
{
    private const CODE_INVALID_CACHE = 1201;
    private const CODE_STORAGE_ERROR = 1202;

    public static function invalidCache(string $reason): static
    {
        return self::createException(
            self::CODE_INVALID_CACHE,
            'INVALID_CACHE',
            "Cache error: {$reason}"
        );
    }

    public static function storageError(string $operation, string $reason): static
    {
        return self::createException(
            self::CODE_STORAGE_ERROR,
            'STORAGE_ERROR',
            "Cache storage error during {$operation}: {$reason}"
        );
    }
}
