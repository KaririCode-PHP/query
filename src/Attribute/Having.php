<?php

declare(strict_types=1);

namespace KaririCode\Query\Attributes;

#[\Attribute(\Attribute::TARGET_METHOD)]
class Having
{
    public function __construct(
        public readonly string $condition
    ) {
    }
}
