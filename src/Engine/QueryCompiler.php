<?php

declare(strict_types=1);

namespace KaririCode\Query\Engine;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Contract\Expression;

final class QueryCompiler
{
    public function __construct(
        private readonly Dialect $dialect
    ) {
    }

    public function compile(Expression $expression): array
    {
        return [
            'sql' => $expression->accept($this->dialect),
            'bindings' => $expression->getBindings(),
        ];
    }
}
