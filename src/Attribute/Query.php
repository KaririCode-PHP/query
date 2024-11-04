<?php

declare(strict_types=1);

namespace KaririCode\Query\Attribute;

#[\Attribute(\Attribute::TARGET_CLASS)]
final class Query
{
    public function __construct(
        public readonly string $name
    ) {
    }
}
