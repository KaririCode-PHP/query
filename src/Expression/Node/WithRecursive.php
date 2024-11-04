<?php

declare(strict_types=1);

namespace KaririCode\Query\Expression\Node;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Contract\Expression;

final class WithRecursive implements Expression
{
    private string $name;
    private string $query;

    public function __construct(string $name, string $query)
    {
        $this->name = $name;
        $this->query = $query;
    }

    public function accept(Dialect $dialect): string
    {
        return $dialect->compileWithRecursive($this->name, $this->query);
    }

    public function getBindings(): array
    {
        return [];
    }
}
