<?php

declare(strict_types=1);

namespace KaririCode\Query\Contract\Dialect;

interface QueryStructureDialect
{
    public function compileSelect(
        array $fields = [],
        bool $distinct = false,
        ?array $distinctOn = null
    ): string;

    public function compileDistinct(
        array $fields = []
    ): string;

    public function compileLock(
        bool $forUpdate = true,
        array $tables = []
    ): string;

    public function compileOrderBy(
        string $field,
        string $direction
    ): string;
}
