<?php

declare(strict_types=1);

namespace KaririCode\Query\Expression\Node;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Contract\Expression;

final class UseIndex implements Expression
{
    private array $indexes;

    public function __construct(array $indexes)
    {
        $this->indexes = $indexes;
    }

    public function accept(Dialect $dialect): string
    {
        return $dialect->compileUseIndex($this->indexes);
    }

    public function getBindings(): array
    {
        return [];
    }
}
