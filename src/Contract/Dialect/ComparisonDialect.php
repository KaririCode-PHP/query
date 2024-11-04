<?php

declare(strict_types=1);

namespace KaririCode\Query\Contract\Dialect;

interface ComparisonDialect
{
    public function compileComparison(
        string $field,
        string $operator,
        mixed $value,
        ?string $paramName = null
    ): string;

    public function compileLogical(
        array $expressions,
        string $operator
    ): string;
}
