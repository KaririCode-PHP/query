<?php

declare(strict_types=1);

namespace KaririCode\Query\Mapper\Converter;

use KaririCode\Query\Attribute;
use KaririCode\Query\Expression\Node;

final class WithRecursiveConverter extends AbstractAttributeConverter
{
    public function convert(object $attribute): object
    {
        return new Node\WithRecursive(
            name: $attribute->name,
            query: $attribute->query
        );
    }

    protected function getSupportedAttributeClass(): string
    {
        return Attribute\WithRecursive::class;
    }
}
