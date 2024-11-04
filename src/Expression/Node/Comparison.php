<?php

declare(strict_types=1);

namespace KaririCode\Query\Expression\Node;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Contract\Expression;

final class Comparison implements Expression
{
    private function __construct(
        private readonly string $field,
        private readonly string $operator,
        private readonly mixed $value,
        private readonly ?string $paramName = null
    ) {
    }

    public static function eq(string $field, mixed $value): self
    {
        return new self($field, '=', $value);
    }

    public static function neq(string $field, mixed $value): self
    {
        return new self($field, '!=', $value);
    }

    public static function gt(string $field, mixed $value): self
    {
        return new self($field, '>', $value);
    }

    public static function gte(string $field, mixed $value): self
    {
        return new self($field, '>=', $value);
    }

    public static function lt(string $field, mixed $value): self
    {
        return new self($field, '<', $value);
    }

    public static function lte(string $field, mixed $value): self
    {
        return new self($field, '<=', $value);
    }

    public static function like(string $field, string $value): self
    {
        return new self($field, 'LIKE', $value);
    }

    public static function in(string $field, array $values): self
    {
        return new self($field, 'IN', $values);
    }

    public function accept(Dialect $dialect): string
    {
        return $dialect->compileComparison(
            $this->field,
            $this->operator,
            $this->value,
            $this->paramName
        );
    }

    public function getBindings(): array
    {
        if (null === $this->value) {
            return [];
        }

        $name = $this->paramName ?? str_replace('.', '_', $this->field);

        if (is_array($this->value)) {
            $bindings = [];
            foreach ($this->value as $i => $value) {
                $bindings["{$name}_{$i}"] = $value;
            }

            return $bindings;
        }

        return [$name => $this->value];
    }
}
