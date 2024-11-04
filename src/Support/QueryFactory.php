<?php

declare(strict_types=1);

namespace KaririCode\Query\Support;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Contract\Processor;
use KaririCode\Query\Engine\QueryEngine;
use KaririCode\Query\Registry\AttributeMapperRegistry;
use KaririCode\Query\Registry\QueryRegistry;

final class QueryFactory
{
    public function __construct(
        private readonly string $connectionName,
        private readonly Dialect $dialect,
        private readonly Processor $processor,
    ) {
    }

    public function create(string $class): object
    {
        $registry = QueryRegistry::getInstance($this->connectionName);
        $registry->register($class);

        $queryEngine = new QueryEngine(
            processor: $this->processor,
            dialect: $this->dialect,
            registry: $registry,
            mapperRegistry: AttributeMapperRegistry::getInstance()
        );

        return new $class($queryEngine);
    }
}
