<?php

declare(strict_types=1);

namespace KaririCode\Query\Expression\Node;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Contract\Expression;
use KaririCode\Query\Contract\QueryBuilder;

final class SubSelect implements Expression
{
    public function __construct(
        private readonly QueryBuilder $query,
        private readonly ?string $alias = null
    ) {
    }

    public function as(string $alias): self
    {
        return new self($this->query, $alias);
    }

    public function accept(Dialect $dialect): string
    {
        return $dialect->compileSubSelect($this->query, $this->alias);
    }

    public function getBindings(): array
    {
        return $this->query->getBindings();
    }
}
