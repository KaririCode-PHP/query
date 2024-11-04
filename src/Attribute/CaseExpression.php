<?php

declare(strict_types=1);

namespace KaririCode\Query\Attribute;

#[\Attribute(\Attribute::TARGET_METHOD)]
final class CaseExpression
{
    public function __construct(
        public readonly array $cases = [],
        public readonly ?string $else = null,
        public readonly ?string $alias = null
    ) {
    }
}
