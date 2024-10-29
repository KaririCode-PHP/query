<?php

declare(strict_types=1);

namespace KaririCode\Query\Attributes;

#[\Attribute(\Attribute::TARGET_CLASS)]
class Query
{
    public function __construct(
        public readonly string $name
    ) {
    }
}
