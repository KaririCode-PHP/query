<?php

declare(strict_types=1);

namespace KaririCode\Query\Contracts;

interface Transformer
{
    public function transform(array $data): array;
}
