<?php

declare(strict_types=1);

namespace KaririCode\Query\Attributes;

#[\Attribute(\Attribute::TARGET_METHOD)]
class OrderBy
{
    public function __construct(
        public readonly array $fields
    ) {
    }
}
