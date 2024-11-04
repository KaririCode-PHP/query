<?php

declare(strict_types=1);

namespace KaririCode\Query\Contract;

interface Clause
{
    public function compile(): string;

    public function getBindings(): array;
}
