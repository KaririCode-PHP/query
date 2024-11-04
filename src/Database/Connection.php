<?php

declare(strict_types=1);

namespace KaririCode\Query\Database;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Contract\Processor;
use KaririCode\Query\Database;
use KaririCode\Query\Engine\DatabaseProcessor;
use KaririCode\Query\Exceptions\ConnectionException;

final class Connection
{
    private readonly \PDO $pdo;
    private readonly Dialect $dialect;
    private ?Transaction $transaction = null;

    public function __construct(
        private readonly ConnectionConfig $config
    ) {
        $this->pdo = $this->createPDO();
        $this->dialect = $this->createDialect();
    }

    public function getName(): string
    {
        return $this->config->getDriver();
    }

    public function getProcessor(): Processor
    {
        return new DatabaseProcessor($this);
    }

    public function prepare(string $sql): \PDOStatement
    {
        return $this->pdo->prepare($sql);
    }

    public function execute(string $sql, array $params = []): \PDOStatement
    {
        $stmt = $this->prepare($sql);
        $stmt->execute($params);

        return $stmt;
    }

    public function query(string $sql): \PDOStatement
    {
        return $this->pdo->query($sql);
    }

    public function getDialect(): Dialect
    {
        return $this->dialect;
    }

    /**
     * Executa um callback dentro de uma transação.
     *
     * @template T
     *
     * @param callable(): T $callback
     *
     * @throws \Throwable
     *
     * @return T
     */
    public function transaction(callable $callback): mixed
    {
        if (null === $this->transaction) {
            $this->transaction = new Transaction($this);
        }

        return $this->transaction->transaction($callback);
    }

    /**
     * Inicia uma nova transação manualmente.
     */
    public function beginTransaction(): void
    {
        if (null === $this->transaction) {
            $this->transaction = new Transaction($this);
        }

        $this->transaction->begin();
    }

    /**
     * Confirma a transação atual.
     */
    public function commit(): void
    {
        if (null === $this->transaction) {
            throw ConnectionException::transactionFailed('No active transaction');
        }

        $this->transaction->commit();
    }

    /**
     * Reverte a transação atual.
     */
    public function rollback(): void
    {
        if (null === $this->transaction) {
            throw ConnectionException::transactionFailed('No active transaction');
        }

        $this->transaction->rollback();
    }

    /**
     * Retorna o último ID inserido.
     */
    public function lastInsertId(?string $name = null): string
    {
        return $this->pdo->lastInsertId($name);
    }

    private function createPDO(): \PDO
    {
        $pdo = new \PDO(
            $this->config->getDsn(),
            $this->config->getUsername(),
            $this->config->getPassword(),
            $this->config->getOptions()
        );

        $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(\PDO::ATTR_DEFAULT_FETCH_MODE, \PDO::FETCH_ASSOC);
        $pdo->setAttribute(\PDO::ATTR_EMULATE_PREPARES, false);

        return $pdo;
    }

    private function createDialect(): Dialect
    {
        return match ($this->config->getDriver()) {
            'mysql' => new Database\Dialect\MySqlDialect(),
            'pgsql' => new Database\Dialect\PostgresDialect(),
            'sqlite' => new Database\Dialect\SQLiteDialect(),
            default => throw ConnectionException::connectionFailed("Unsupported driver: {$this->config->getDriver()}")
        };
    }
}
