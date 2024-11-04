<?php

declare(strict_types=1);

namespace KaririCode\Query\Expression\Trait;

trait ScalarFunctionTrait
{
    public const TYPE_SCALAR = 'scalar';

    protected static function buildScalar(
        string $name,
        array|string $arguments,
        ?string $alias = null
    ): self {
        return new self(
            type: self::TYPE_SCALAR,
            name: $name,
            arguments: is_array($arguments) ? $arguments : [$arguments],
            alias: $alias
        );
    }

    public static function coalesce(array $arguments, ?string $alias = null): self
    {
        return self::buildScalar('COALESCE', $arguments, $alias);
    }

    public static function nullIf(string $expr1, string $expr2, ?string $alias = null): self
    {
        return self::buildScalar('NULLIF', [$expr1, $expr2], $alias);
    }

    public static function cast(string $expression, string $type, ?string $alias = null): self
    {
        return self::buildScalar('CAST', [$expression, $type], $alias);
    }
}
