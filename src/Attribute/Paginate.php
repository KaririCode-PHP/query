<?php

declare(strict_types=1);

namespace KaririCode\Query\Attributes;

#[\Attribute(\Attribute::TARGET_METHOD)]
class Paginate
{
    public function __construct(
        public readonly int $perPage = 15
    ) {
    }
}
