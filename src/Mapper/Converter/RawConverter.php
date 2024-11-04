<?php

declare(strict_types=1);

namespace KaririCode\Query\Mapper\Converter;

use KaririCode\Query\Attribute;
use KaririCode\Query\Expression\Node;

final class RawConverter extends AbstractAttributeConverter
{
    public function convert(object $attribute): object
    {
        return new Node\Raw(
            expression: $attribute->expression,
            bindings: $attribute->bindings
        );
    }

    protected function getSupportedAttributeClass(): string
    {
        return Attribute\Raw::class;
    }
}
