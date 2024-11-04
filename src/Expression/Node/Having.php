<?php

declare(strict_types=1);

namespace KaririCode\Query\Expression\Node;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Contract\Expression;

final class Having implements Expression
{
    public function __construct(
        public readonly Expression $condition,
        public readonly string $boolean = 'AND'
    ) {
    }

    public function accept(Dialect $dialect): string
    {
        return sprintf(
            'HAVING %s',
            $this->condition->accept($dialect)
        );
    }

    public function getBindings(): array
    {
        return $this->condition->getBindings();
    }
}
