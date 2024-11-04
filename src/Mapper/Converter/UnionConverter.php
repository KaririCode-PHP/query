<?php

declare(strict_types=1);

namespace KaririCode\Query\Mapper\Converter;

use KaririCode\Query\Attribute;
use KaririCode\Query\Expression\Node;

final class UnionConverter extends AbstractAttributeConverter
{
    public function convert(object $attribute): object
    {
        return new Node\Union(
            left: $attribute->left,
            right: $attribute->right,
            all: $attribute->all ?? false
        );
    }

    protected function getSupportedAttributeClass(): string
    {
        return Attribute\Union::class;
    }
}
