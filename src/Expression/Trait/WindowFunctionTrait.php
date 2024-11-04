<?php

declare(strict_types=1);

namespace KaririCode\Query\Expression\Trait;

trait WindowFunctionTrait
{
    public const TYPE_WINDOW = 'window';

    protected static function buildWindow(
        string $name,
        mixed $arguments = null,
        ?array $partition = [],
        ?array $orderBy = [],
        ?string $frame = null,
        ?string $alias = null
    ): self {
        $options = array_filter([
            'partition' => $partition,
            'orderBy' => $orderBy,
            'frame' => $frame,
        ]);

        return new self(
            type: self::TYPE_WINDOW,
            name: $name,
            arguments: is_array($arguments) ? $arguments : [$arguments],
            options: $options,
            alias: $alias
        );
    }

    public static function rowNumber(
        ?string $alias = null,
        ?array $partition = [],
        ?array $orderBy = []
    ): self {
        return self::buildWindow('ROW_NUMBER', null, $partition, $orderBy, null, $alias);
    }

    public static function rank(
        ?string $alias = null,
        ?array $partition = [],
        ?array $orderBy = []
    ): self {
        return self::buildWindow('RANK', null, $partition, $orderBy, null, $alias);
    }

    public static function denseRank(
        ?string $alias = null,
        ?array $partition = [],
        ?array $orderBy = []
    ): self {
        return self::buildWindow('DENSE_RANK', null, $partition, $orderBy, null, $alias);
    }

    public static function lag(
        string $field,
        int $offset = 1,
        mixed $default = null,
        ?string $alias = null,
        ?array $partition = [],
        ?array $orderBy = []
    ): self {
        $arguments = [$field];
        if (1 !== $offset || null !== $default) {
            $arguments[] = $offset;
            if (null !== $default) {
                $arguments[] = $default;
            }
        }

        return self::buildWindow('LAG', $arguments, $partition, $orderBy, null, $alias);
    }

    public static function lead(
        string $field,
        int $offset = 1,
        mixed $default = null,
        ?string $alias = null,
        ?array $partition = [],
        ?array $orderBy = []
    ): self {
        $arguments = [$field];
        if (1 !== $offset || null !== $default) {
            $arguments[] = $offset;
            if (null !== $default) {
                $arguments[] = $default;
            }
        }

        return self::buildWindow('LEAD', $arguments, $partition, $orderBy, null, $alias);
    }

    public static function firstValue(
        string $field,
        ?string $alias = null,
        ?array $partition = [],
        ?array $orderBy = [],
        ?string $frame = null
    ): self {
        return self::buildWindow('FIRST_VALUE', $field, $partition, $orderBy, $frame, $alias);
    }

    public static function lastValue(
        string $field,
        ?string $alias = null,
        ?array $partition = [],
        ?array $orderBy = [],
        ?string $frame = null
    ): self {
        return self::buildWindow('LAST_VALUE', $field, $partition, $orderBy, $frame, $alias);
    }

    public static function nthValue(
        string $field,
        int $n,
        ?string $alias = null,
        ?array $partition = [],
        ?array $orderBy = [],
        ?string $frame = null
    ): self {
        return self::buildWindow('NTH_VALUE', [$field, $n], $partition, $orderBy, $frame, $alias);
    }

    public static function ntile(
        int $buckets,
        ?string $alias = null,
        ?array $partition = [],
        ?array $orderBy = []
    ): self {
        return self::buildWindow('NTILE', $buckets, $partition, $orderBy, null, $alias);
    }
}
