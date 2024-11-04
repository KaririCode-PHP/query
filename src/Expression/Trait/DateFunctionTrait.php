<?php

declare(strict_types=1);

namespace KaririCode\Query\Expression\Trait;

use KaririCode\Query\Contract\Expression;

trait DateFunctionTrait
{
    public const TYPE_DATE = 'date';

    protected static function buildDate(
        string $name,
        array|string $arguments,
        ?string $alias = null,
        ?array $options = null
    ): self {
        return new self(
            type: self::TYPE_DATE,
            name: $name,
            arguments: is_array($arguments) ? $arguments : [$arguments],
            options: $options,
            alias: $alias
        );
    }

    public static function dateFormat(string $field, string $format, ?string $alias = null): self
    {
        return self::buildDate('FORMAT', [$field, $format], $alias);
    }

    public static function dateDiff(
        string|Expression $start,
        string|Expression $end,
        ?string $unit = null,
        ?string $alias = null
    ): self {
        return self::buildDate('DIFF', [$start, $end], $alias, ['unit' => $unit]);
    }

    public static function dateAdd(string $field, string $interval, ?string $alias = null): self
    {
        return self::buildDate('ADD', [$field, $interval], $alias);
    }

    public static function dateSub(string $field, string $interval, ?string $alias = null): self
    {
        return self::buildDate('SUB', [$field, $interval], $alias);
    }
}
