<?php

declare(strict_types=1);

namespace KaririCode\Query\Contract\Dialect;

interface IndexDialect
{
    public function compileUseIndex(array $indexes): string;

    public function compileForceIndex(array $indexes): string;

    public function compileIgnoreIndex(array $indexes): string;
}
