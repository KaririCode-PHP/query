<?php

declare(strict_types=1);

namespace KaririCode\Query\Contract\Dialect;

interface FunctionDialect
{
    public function compileFunction(
        string $name,
        string $arguments,
        ?string $alias = null,
        ?array $options = null
    ): string;
}
