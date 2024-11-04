<?php

declare(strict_types=1);

namespace KaririCode\Query\Registry;

use KaririCode\Query\Support\MethodMetadata;
use KaririCode\Query\Support\QueryMetadata;

final class QueryRegistry
{
    private static array $instances = [];
    private array $queries = [];
    private array $cache = [];
    private bool $frozen = false;

    private function __construct(
        private readonly string $connectionName
    ) {
    }

    public static function getInstance(string $connectionName = 'mysql'): self
    {
        if (!isset(self::$instances[$connectionName])) {
            self::$instances[$connectionName] = new self($connectionName);
        }

        return self::$instances[$connectionName];
    }

    public function register(string $class): void
    {
        if ($this->frozen) {
            throw new \RuntimeException('Registry is frozen and cannot accept new registrations');
        }

        if ($this->has($class)) {
            return;
        }

        $metadata = new QueryMetadata($class);
        $reflection = new \ReflectionClass($class);

        $metadata->addClass($reflection);

        foreach ($reflection->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
            if ($method->getAttributes()) {
                $metadata->addMethod($method);
            }
        }

        $this->queries[$class] = $metadata;
    }

    public function registerBatch(array $classes): void
    {
        foreach ($classes as $class) {
            $this->register($class);
        }
    }

    public function get(string $class): QueryMetadata
    {
        if (!$this->has($class)) {
            throw new \RuntimeException(sprintf("Query class not registered in connection '%s': %s", $this->connectionName, $class));
        }

        return $this->queries[$class];
    }

    public function getMethodMetadata(string $class, string $method): MethodMetadata
    {
        $cacheKey = "$class::$method";

        if (isset($this->cache[$cacheKey])) {
            return $this->cache[$cacheKey];
        }

        $metadata = $this->get($class)->getMethod($method);
        $this->cache[$cacheKey] = $metadata;

        return $metadata;
    }

    public function has(string $class): bool
    {
        return isset($this->queries[$class]);
    }

    public function getRegisteredClasses(): array
    {
        return array_keys($this->queries);
    }

    public function clear(): void
    {
        if ($this->frozen) {
            throw new \RuntimeException('Registry is frozen and cannot be cleared');
        }

        $this->queries = [];
        $this->cache = [];
    }

    public function freeze(): void
    {
        $this->frozen = true;
    }

    public function isFrozen(): bool
    {
        return $this->frozen;
    }

    public static function clearAll(): void
    {
        foreach (self::$instances as $instance) {
            $instance->clear();
        }
        self::$instances = [];
    }

    public static function exists(string $connectionName): bool
    {
        return isset(self::$instances[$connectionName]);
    }

    public function getConnectionName(): string
    {
        return $this->connectionName;
    }

    // Prevent cloning
    private function __clone()
    {
    }

    // Prevent unserialization
    public function __wakeup()
    {
        throw new \RuntimeException('Cannot unserialize singleton');
    }
}
