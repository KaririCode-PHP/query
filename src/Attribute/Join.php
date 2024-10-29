<?php

declare(strict_types=1);

namespace KaririCode\Query\Attributes;

#[\Attribute(\Attribute::TARGET_METHOD)]
class Join
{
    public function __construct(
        public readonly string $table,
        public readonly string $condition,
        public readonly string $type = 'INNER'
    ) {
    }
}
