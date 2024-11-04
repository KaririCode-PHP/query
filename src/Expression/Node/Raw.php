<?php

declare(strict_types=1);

namespace KaririCode\Query\Expression\Node;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Contract\Expression;

final class Raw implements Expression
{
    public function __construct(
        private readonly string $expression,
        private readonly array $bindings = []
    ) {
    }

    public function accept(Dialect $dialect): string
    {
        return $this->expression;
    }

    public function getBindings(): array
    {
        return $this->bindings;
    }
}
