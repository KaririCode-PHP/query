<?php

declare(strict_types=1);

namespace KaririCode\Query\Contract;

interface Expression
{
    public function accept(Dialect $dialect): string;

    public function getBindings(): array;
}
