<?php

declare(strict_types=1);

namespace KaririCode\Query\Attribute;

#[\Attribute(\Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
final class Aggregate
{
    public function __construct(
        public readonly string $function,
        public readonly string $field,
        public readonly string $alias,
        public readonly ?string $filter = null
    ) {
    }
}
