<?php

declare(strict_types=1);

namespace KaririCode\Query\Engine;

use KaririCode\Query\Contract\Expression;
use KaririCode\Query\Contract\Processor;
use KaririCode\Query\Database\Connection;
use KaririCode\Query\Engine\Processor\SelectProcessor;
use KaririCode\Query\Support\AttributeReader;

final class DatabaseProcessor implements Processor
{
    public function __construct(
        private readonly Connection $connection
    ) {
    }

    public function process(array $attributes): Expression
    {
        $processor = new SelectProcessor(new AttributeReader());

        return $processor->process($attributes);
    }

    public function execute(string $sql, array $params): array
    {
        $stmt = $this->connection->execute($sql, $params);

        return $stmt->fetchAll();
    }
}
