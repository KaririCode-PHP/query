<?php

declare(strict_types=1);

namespace KaririCode\Query\Attribute;

#[\Attribute(\Attribute::TARGET_METHOD)]
final class Window
{
    public function __construct(
        public readonly string $function,
        public readonly string $field = '',
        public readonly array $partition = [],
        public readonly array $orderBy = [],
        public readonly ?string $frame = null,
        public readonly ?string $alias = null
    ) {
    }
}
