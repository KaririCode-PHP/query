<?php

declare(strict_types=1);

namespace KaririCode\Query\Contract\Dialect;

interface LimitOffsetDialect
{
    public function compileLimit(int $value): string;

    public function compileOffset(int $value): string;
}
