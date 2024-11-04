<?php

declare(strict_types=1);

namespace KaririCode\Query\Expression\Node;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Contract\Expression;

final class OrderBy implements Expression
{
    private function __construct(
        private readonly string $field,
        private readonly string $direction
    ) {
    }

    public static function asc(string $field): self
    {
        return new self($field, 'ASC');
    }

    public static function desc(string $field): self
    {
        return new self($field, 'DESC');
    }

    public function accept(Dialect $dialect): string
    {
        return $dialect->compileOrderBy($this->field, $this->direction);
    }

    public function getBindings(): array
    {
        return [];
    }
}
