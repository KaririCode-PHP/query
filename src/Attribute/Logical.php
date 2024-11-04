<?php

declare(strict_types=1);

namespace KaririCode\Query\Attribute;

#[\Attribute(\Attribute::TARGET_METHOD)]
final class Logical
{
    public function __construct(
        public readonly string $operator,
        public readonly array $expressions
    ) {
    }
}
