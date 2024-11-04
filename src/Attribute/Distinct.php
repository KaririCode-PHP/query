<?php

declare(strict_types=1);

namespace KaririCode\Query\Attribute;

#[\Attribute(\Attribute::TARGET_METHOD)]
final class Distinct
{
    /**
     * @param array<string> $fields Fields for DISTINCT ON (PostgreSQL) or regular DISTINCT
     * @param bool $on Whether to use DISTINCT ON syntax (if supported by dialect)
     */
    public function __construct(
        public readonly array $fields = [],
        public readonly bool $on = false
    ) {
    }
}
