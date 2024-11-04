<?php

declare(strict_types=1);

namespace KaririCode\Query\Mapper\Converter;

use KaririCode\Query\Attribute;
use KaririCode\Query\Expression\Node;

final class SelectConverter extends AbstractAttributeConverter
{
    public function convert(object $attribute): object
    {
        return new Node\Select(
            fields: $attribute->fields,
            distinct: $attribute->distinct
        );
    }

    protected function getSupportedAttributeClass(): string
    {
        return Attribute\Select::class;
    }
}
