<?php

declare(strict_types=1);

namespace KaririCode\Query\Attribute;

#[\Attribute(\Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
final class Join
{
    public function __construct(
        public readonly string $table,
        public readonly string $condition,
        public readonly string $type = 'INNER'
    ) {
    }
}
