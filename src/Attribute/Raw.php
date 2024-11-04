<?php

declare(strict_types=1);

namespace KaririCode\Query\Attribute;

use KaririCode\Query\Contract\Expression;

#[\Attribute(\Attribute::TARGET_METHOD)]
final class Raw
{
    public function __construct(
        public readonly Expression $expression,
        public readonly array $bindings = []
    ) {
    }
}
