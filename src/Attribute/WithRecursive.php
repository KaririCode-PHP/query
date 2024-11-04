<?php

declare(strict_types=1);

namespace KaririCode\Query\Attribute;

#[\Attribute(\Attribute::TARGET_METHOD)]
final class WithRecursive
{
    public function __construct(
        public readonly string $name,
        public readonly string $query
    ) {
    }
}
