<?php

declare(strict_types=1);

namespace KaririCode\Query\Contract\Dialect;

interface BasicDialect
{
    public function quoteIdentifier(string $identifier): string;

    public function quoteString(string $value): string;

    public function formatValue(mixed $value): string;

    public function alias(string $expression, string $alias): string;
}
