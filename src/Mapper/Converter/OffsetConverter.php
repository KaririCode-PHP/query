<?php

declare(strict_types=1);

namespace KaririCode\Query\Mapper\Converter;

use KaririCode\Query\Attribute;
use KaririCode\Query\Expression\Node;

final class OffsetConverter extends AbstractAttributeConverter
{
    public function convert(object $attribute): object
    {
        return new Node\Offset(
            value: $attribute->value
        );
    }

    protected function getSupportedAttributeClass(): string
    {
        return Attribute\Offset::class;
    }
}
