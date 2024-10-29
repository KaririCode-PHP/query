<?php

declare(strict_types=1);

namespace KaririCode\Query\Contracts;

interface Queryable
{
    public function toQuery(): array;

    public function getParams(): array;
}
