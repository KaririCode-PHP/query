<?php

declare(strict_types=1);

namespace KaririCode\Query\Database;

final class ConnectionPool
{
    /** @var array<string, Connection> */
    private array $connections = [];

    /** @var array<string, Connection> */
    private array $active = [];

    public function __construct(
        private readonly int $maxConnections = 10
    ) {
    }

    public function get(ConnectionConfig $config): Connection
    {
        $key = $this->getConnectionKey($config);

        if (!isset($this->connections[$key])) {
            $this->validateConnectionLimit();
            $this->connections[$key] = $this->createConnection($config);
        }

        $connection = $this->connections[$key];
        $this->active[$key] = $connection;

        return $connection;
    }

    public function release(Connection $connection): void
    {
        $key = array_search($connection, $this->active, true);
        if (false !== $key) {
            unset($this->active[$key]);
        }
    }

    private function createConnection(ConnectionConfig $config): Connection
    {
        return new Connection($config);
    }

    private function validateConnectionLimit(): void
    {
        if (count($this->active) >= $this->maxConnections) {
            throw new \RuntimeException('Connection pool limit reached');
        }
    }

    private function getConnectionKey(ConnectionConfig $config): string
    {
        return md5(serialize([
            $config->getDriver(),
            $config->getUsername(),
            $config->getPassword(),
            $config->getDsn(),
        ]));
    }
}
