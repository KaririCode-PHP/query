<?php

declare(strict_types=1);

namespace KaririCode\Query\Expression\Node;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Contract\Expression;

final class NotExists implements Expression
{
    public function __construct(
        private readonly Expression $expression
    ) {
    }

    public function accept(Dialect $dialect): string
    {
        return 'NOT ' . $dialect->compileExists($this->expression);
    }

    public function getBindings(): array
    {
        return $this->expression->getBindings();
    }
}
