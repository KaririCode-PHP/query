<?php

declare(strict_types=1);

namespace KaririCode\Query\Mapper\Converter;

use KaririCode\Query\Attribute;
use KaririCode\Query\Expression\Node;

final class DistinctConverter extends AbstractAttributeConverter
{
    public function convert(object $attribute): object
    {
        return new Node\Distinct(
            fields: $attribute->fields,
            on: $attribute->on
        );
    }

    protected function getSupportedAttributeClass(): string
    {
        return Attribute\Distinct::class;
    }
}
