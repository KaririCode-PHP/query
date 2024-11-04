<?php

declare(strict_types=1);

namespace KaririCode\Query\Expression\Node;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Contract\Expression;

final class Join implements Expression
{
    public function __construct(
        public readonly string $table,
        public readonly string $condition,
        public readonly string $type = 'INNER'
    ) {
    }

    public function accept(Dialect $dialect): string
    {
        return sprintf(
            '%s JOIN %s ON %s',
            strtoupper($this->type),
            $this->table,
            $this->condition
        );
    }

    public function getBindings(): array
    {
        return [];
    }
}
