<?php

declare(strict_types=1);

namespace KaririCode\Query\Expression\Node;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Contract\Expression;

final class Logical implements Expression
{
    private function __construct(
        private readonly array $expressions,
        private readonly string $operator
    ) {
    }

    public static function and(Expression ...$expressions): self
    {
        return new self($expressions, 'AND');
    }

    public static function or(Expression ...$expressions): self
    {
        return new self($expressions, 'OR');
    }

    public function accept(Dialect $dialect): string
    {
        return $dialect->compileLogical(
            $this->expressions,
            $this->operator
        );
    }

    public function getBindings(): array
    {
        $bindings = [];
        foreach ($this->expressions as $expr) {
            $bindings = array_merge($bindings, $expr->getBindings());
        }

        return $bindings;
    }
}
