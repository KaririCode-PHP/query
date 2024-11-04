<?php

declare(strict_types=1);

namespace KaririCode\Query\Expression\Node;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Contract\Expression;

final class Select implements Expression
{
    public function __construct(
        public readonly array $fields = [],
        public readonly bool $distinct = false
    ) {
    }

    public function accept(Dialect $dialect): string
    {
        return $dialect->compileSelect(
            $this->fields,
            $this->distinct,
        );
    }

    public function getBindings(): array
    {
        return [];
    }
}
