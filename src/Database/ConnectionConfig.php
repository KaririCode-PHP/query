<?php

declare(strict_types=1);

namespace KaririCode\Query\Database;

final class ConnectionConfig
{
    private array $options;

    public function __construct(
        private readonly string $driver,
        private readonly string $database,
        private readonly string $host = '',
        private readonly string $username = '',
        private readonly string $password = '',
        private readonly ?int $port = 0,
        ?array $options = []
    ) {
        $this->options = $this->prepareOptions($options);
    }

    public function getDsn(): string
    {
        return match ($this->driver) {
            'mysql' => $this->getMySqlDsn(),
            'pgsql' => $this->getPostgresDsn(),
            'sqlite' => $this->getSQLiteDsn(),
            default => throw new \RuntimeException("Unsupported driver: {$this->driver}")
        };
    }

    public function getDriver(): string
    {
        return $this->driver;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function getOptions(): array
    {
        return $this->options;
    }

    private function getMySqlDsn(): string
    {
        $params = http_build_query([
            'host' => $this->host,
            'port' => $this->port,
            'dbname' => $this->database,
            'charset' => 'utf8mb4',
        ], '', ';');

        return "mysql:{$params}";
    }

    private function getPostgresDsn(): string
    {
        $params = http_build_query([
            'host' => $this->host,
            'port' => $this->port,
            'dbname' => $this->database,
        ], '', ' ');

        return "pgsql:{$params}";
    }

    private function getSQLiteDsn(): string
    {
        return "sqlite:{$this->database}";
    }

    private function prepareOptions(array $options): array
    {
        return array_merge($this->getDefaultOptions(), $options);
    }

    private function getDefaultOptions(): array
    {
        return [
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            \PDO::ATTR_EMULATE_PREPARES => false,
        ];
    }
}
