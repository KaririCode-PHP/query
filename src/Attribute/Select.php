<?php

declare(strict_types=1);

namespace KaririCode\Query\Attribute;

#[\Attribute(\Attribute::TARGET_METHOD)]
final class Select
{
    public function __construct(
        public readonly array $fields = [],
        public readonly bool $distinct = false
    ) {
    }
}
