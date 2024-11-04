<?php

declare(strict_types=1);

namespace KaririCode\Query\Contract;

interface Processor
{
    public function process(array $attributes): Expression;

    public function execute(string $sql, array $params): array;
}
