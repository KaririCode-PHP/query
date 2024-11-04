<?php

declare(strict_types=1);

namespace KaririCode\Query\Engine;

use KaririCode\Query\Contract\Processor;
use KaririCode\Query\Result\Collection;

final class QueryExecutor
{
    public function __construct(
        private readonly Processor $processor
    ) {
    }

    public function execute(string $sql, array $bindings): Collection
    {
        $results = $this->processor->execute($sql, $bindings);

        return new Collection($results);
    }
}
