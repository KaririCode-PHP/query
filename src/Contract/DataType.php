<?php

declare(strict_types=1);

namespace KaririCode\Query\Contract;

interface DataType
{
    public function toDatabaseValue(mixed $value, Dialect $dialect): string;

    public function fromDatabaseValue(mixed $value): mixed;
}
