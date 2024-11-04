<?php

declare(strict_types=1);

namespace KaririCode\Query\Expression\Node;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Contract\Expression;

final class Offset implements Expression
{
    private int $value;

    public function __construct(int $value)
    {
        $this->value = $value;
    }

    public function accept(Dialect $dialect): string
    {
        return $dialect->compileOffset($this->value);
    }

    public function getBindings(): array
    {
        return [];
    }
}
