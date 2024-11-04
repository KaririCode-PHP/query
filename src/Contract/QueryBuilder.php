<?php

declare(strict_types=1);

namespace KaririCode\Query\Contract;

interface QueryBuilder
{
    public function toSql(): string;

    public function getBindings(): array;
}
