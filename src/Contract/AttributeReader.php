<?php

declare(strict_types=1);

namespace KaririCode\Query\Contract;

interface AttributeReader
{
    public function getAttribute(array $attributes, string $class): ?object;

    public function getAttributes(array $attributes, string $class): array;
}
