<?php

declare(strict_types=1);

namespace KaririCode\Query\Contract;

interface Criteria
{
    public function toConditions(): array;

    public function toOrderBy(): string;

    public function getPagination(): ?array;
}
