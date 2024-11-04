<?php

declare(strict_types=1);

namespace KaririCode\Query\Expression\Trait;

trait AggregateFunctionTrait
{
    public const TYPE_AGGREGATE = 'aggregate';

    public static function aggregate(
        string $name,
        array|string $arguments,
        ?string $alias = null,
        ?array $options = null
    ): self {
        return new self(
            type: self::TYPE_AGGREGATE,
            name: $name,
            arguments: is_array($arguments) ? $arguments : [$arguments],
            options: $options,
            alias: $alias
        );
    }

    public static function count(string $field, ?string $alias = null, bool $distinct = false): self
    {
        return self::aggregate('COUNT', $field, $alias, ['distinct' => $distinct]);
    }

    public static function sum(string $field, ?string $alias = null): self
    {
        return self::aggregate('SUM', $field, $alias);
    }

    public static function avg(string $field, ?string $alias = null): self
    {
        return self::aggregate('AVG', $field, $alias);
    }

    public static function min(string $field, ?string $alias = null): self
    {
        return self::aggregate('MIN', $field, $alias);
    }

    public static function max(string $field, ?string $alias = null): self
    {
        return self::aggregate('MAX', $field, $alias);
    }
}
