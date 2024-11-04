<?php

declare(strict_types=1);

namespace KaririCode\Query\Expression\Node;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Contract\Expression;

final class CaseExpression implements Expression
{
    /** @var array<array{Expression, Expression}> */
    private array $cases = [];

    private ?Expression $else = null;
    private ?string $alias = null;

    public function when(Expression $condition, Expression $result): self
    {
        $clone = clone $this;
        $clone->cases[] = [$condition, $result];

        return $clone;
    }

    public function else(Expression $result): self
    {
        $clone = clone $this;
        $clone->else = $result;

        return $clone;
    }

    public function as(string $alias): self
    {
        $clone = clone $this;
        $clone->alias = $alias;

        return $clone;
    }

    public function accept(Dialect $dialect): string
    {
        $sql = $dialect->compileCase(
            cases: $this->cases,
            else: $this->else,
            alias: $this->alias
        );

        return $sql;
    }

    public function getBindings(): array
    {
        $bindings = [];

        foreach ($this->cases as [$condition, $result]) {
            $bindings = array_merge(
                $bindings,
                $condition->getBindings(),
                $result->getBindings()
            );
        }

        if ($this->else) {
            $bindings = array_merge($bindings, $this->else->getBindings());
        }

        return $bindings;
    }
}
