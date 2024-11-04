<?php

declare(strict_types=1);

namespace KaririCode\Query\Expression\Node;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Contract\Expression;

final class IndexHint implements Expression
{
    private string $index;
    private string $type;

    public function __construct(string $index, string $type = 'USE')
    {
        $this->index = $index;
        $this->type = strtoupper($type);
    }

    public function accept(Dialect $dialect): string
    {
        return $dialect->compileIndexHint($this->index, $this->type);
    }

    public function getBindings(): array
    {
        return [];
    }
}
