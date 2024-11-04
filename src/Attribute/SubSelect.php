<?php

declare(strict_types=1);

namespace KaririCode\Query\Attribute;

use KaririCode\Query\Contract\QueryBuilder;

#[\Attribute(\Attribute::TARGET_METHOD)]
final class SubSelect
{
    public function __construct(
        public readonly QueryBuilder $query,
        public readonly ?string $alias = null
    ) {
    }
}
