<?php

declare(strict_types=1);

namespace KaririCode\Query\Expression\Node;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Contract\Expression;

final class Union implements Expression
{
    public function __construct(
        private readonly Expression $left,
        private readonly Expression $right,
        private readonly bool $all = false
    ) {
    }

    public function accept(Dialect $dialect): string
    {
        return sprintf(
            '(%s) UNION %s(%s)',
            $this->left->accept($dialect),
            $this->all ? 'ALL ' : '',
            $this->right->accept($dialect)
        );
    }

    public function getBindings(): array
    {
        return array_merge(
            $this->left->getBindings(),
            $this->right->getBindings()
        );
    }
}
