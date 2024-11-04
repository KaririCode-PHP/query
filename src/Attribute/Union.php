<?php

declare(strict_types=1);

namespace KaririCode\Query\Attribute;

#[\Attribute(\Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
final class Union
{
    public function __construct(
        public readonly string $query,
        public readonly bool $all = false
    ) {
    }
}
