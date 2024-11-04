<?php

declare(strict_types=1);

namespace KaririCode\Query\Contract\Dialect;

interface AggregateFunctionDialect
{
    public function compileAggregate(
        string $function,
        string $field,
        ?string $alias = null,
        ?string $filter = null
    ): string;
}
