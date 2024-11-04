<?php

declare(strict_types=1);

namespace KaririCode\Query\Contract;

interface AttributeConverter
{
    public function convert(object $attribute): object;

    public function supports(string $attributeClass): bool;
}
