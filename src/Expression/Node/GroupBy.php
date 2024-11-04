<?php

declare(strict_types=1);

namespace KaririCode\Query\Expression\Node;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Contract\Expression;

final class GroupBy implements Expression
{
    public function __construct(
        private readonly array $fields
    ) {
    }

    public function accept(Dialect $dialect): string
    {
        return 'GROUP BY ' . implode(', ', $this->fields);
    }

    public function getBindings(): array
    {
        return [];
    }
}
