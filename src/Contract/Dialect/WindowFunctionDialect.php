<?php

declare(strict_types=1);

namespace KaririCode\Query\Contract\Dialect;

interface WindowFunctionDialect
{
    public function compileWindow(
        string $function,
        string $field,
        array $partition = [],
        array $orderBy = [],
        ?string $frame = null
    ): string;
}
