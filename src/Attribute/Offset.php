<?php

declare(strict_types=1);

namespace KaririCode\Query\Attribute;

#[\Attribute(\Attribute::TARGET_METHOD)]
final class Offset
{
    public function __construct(
        public readonly int $value
    ) {
    }
}
