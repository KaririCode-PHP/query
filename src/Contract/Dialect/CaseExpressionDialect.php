<?php

declare(strict_types=1);

namespace KaririCode\Query\Contract\Dialect;

interface CaseExpressionDialect
{
    public function compileCase(
        array $cases,
        $else = null,
        ?string $alias = null
    ): string;
}
