<?php

declare(strict_types=1);

namespace KaririCode\Query\Exceptions;

class ConnectionException extends QueryException
{
    private const CODE_CONNECTION_FAILED = 1504;
    private const CODE_TRANSACTION_FAILED = 1505;

    public static function connectionFailed(string $reason): static
    {
        return self::createException(
            self::CODE_CONNECTION_FAILED,
            'CONNECTION_FAILED',
            "Database connection failed: {$reason}"
        );
    }

    public static function transactionFailed(string $reason): static
    {
        return self::createException(
            self::CODE_TRANSACTION_FAILED,
            'TRANSACTION_FAILED',
            "Transaction failed: {$reason}"
        );
    }
}
