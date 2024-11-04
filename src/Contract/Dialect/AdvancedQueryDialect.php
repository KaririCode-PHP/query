<?php

declare(strict_types=1);

namespace KaririCode\Query\Contract\Dialect;

use KaririCode\Query\Contract\Expression;
use KaririCode\Query\Contract\QueryBuilder;

interface AdvancedQueryDialect
{
    public function compileSubSelect(
        QueryBuilder $query,
        ?string $alias = null
    ): string;

    public function compileUnion(
        array $queries,
        bool $all = false
    ): string;

    public function compileWith(
        array $ctes
    ): string;

    public function compileExists(
        Expression $expression
    ): string;
}
