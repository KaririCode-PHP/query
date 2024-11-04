<?php

declare(strict_types=1);

namespace KaririCode\Query\Expression\Node;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Contract\Expression;

final class Aggregate implements Expression
{
    private function __construct(
        private readonly string $function,
        private readonly string $field,
        private readonly ?string $alias = null,
        private readonly ?string $filter = null,
    ) {
    }

    public static function count(string $field, ?string $alias = null): self
    {
        return new self('COUNT', $field, $alias);
    }

    public static function sum(string $field, ?string $alias = null): self
    {
        return new self('SUM', $field, $alias);
    }

    public static function avg(string $field, ?string $alias = null): self
    {
        return new self('AVG', $field, $alias);
    }

    public static function max(string $field, ?string $alias = null): self
    {
        return new self('MAX', $field, $alias);
    }

    public static function min(string $field, ?string $alias = null): self
    {
        return new self('MIN', $field, $alias);
    }

    public function accept(Dialect $dialect): string
    {
        return $dialect->compileAggregate(
            $this->function,
            $this->field,
            $this->alias,
            $this->filter
        );
    }

    public function getBindings(): array
    {
        return []; // Aggregate também não necessita de bindings
    }
}
