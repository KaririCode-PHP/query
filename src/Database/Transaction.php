<?php

declare(strict_types=1);

namespace KaririCode\Query\Database;

use KaririCode\Query\Exceptions\ConnectionException;

final class Transaction
{
    private int $level = 0;

    public function __construct(
        private readonly Connection $connection
    ) {
    }

    public function begin(): void
    {
        if (0 === $this->level) {
            $this->connection->execute('BEGIN');
        } elseif ($this->connection->getDialect()->supportsSavepoints()) {
            $this->createSavepoint();
        }
        ++$this->level;
    }

    public function commit(): void
    {
        if (0 === $this->level) {
            throw ConnectionException::transactionFailed('No active transaction');
        }

        --$this->level;

        if (0 === $this->level) {
            $this->connection->execute('COMMIT');
        } else {
            $this->releaseSavepoint();
        }
    }

    public function rollback(): void
    {
        if (0 === $this->level) {
            throw ConnectionException::transactionFailed('No active transaction');
        }

        --$this->level;

        if (0 === $this->level) {
            $this->connection->execute('ROLLBACK');
        } else {
            $this->rollbackToSavepoint();
        }
    }

    public function transaction(callable $callback): mixed
    {
        try {
            $this->begin();
            $result = $callback();
            $this->commit();

            return $result;
        } catch (\Throwable $e) {
            $this->rollback();
            throw $e;
        }
    }

    private function createSavepoint(): void
    {
        $this->connection->execute("SAVEPOINT LEVEL_{$this->level}");
    }

    private function releaseSavepoint(): void
    {
        $this->connection->execute("RELEASE SAVEPOINT LEVEL_{$this->level}");
    }

    private function rollbackToSavepoint(): void
    {
        $this->connection->execute("ROLLBACK TO SAVEPOINT LEVEL_{$this->level}");
    }
}
