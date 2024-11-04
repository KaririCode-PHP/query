<?php

declare(strict_types=1);

namespace KaririCode\Query\Mapper\Converter;

use KaririCode\Query\Attribute;
use KaririCode\Query\Expression\Node;

final class HavingConverter extends AbstractAttributeConverter
{
    public function convert(object $attribute): object
    {
        return new Node\Having(
            condition: $attribute->condition,
            boolean: $attribute->boolean ?? 'AND'
        );
    }

    protected function getSupportedAttributeClass(): string
    {
        return Attribute\Having::class;
    }
}
