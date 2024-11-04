<?php

declare(strict_types=1);

namespace KaririCode\Query\Contract\Dialect;

interface RecursiveQueryDialect
{
    public function compileWithRecursive(string $name, string $query): string;
}
