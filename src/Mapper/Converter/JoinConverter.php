<?php

declare(strict_types=1);

namespace KaririCode\Query\Mapper\Converter;

use KaririCode\Query\Attribute;
use KaririCode\Query\Expression\Node;

final class JoinConverter extends AbstractAttributeConverter
{
    public function convert(object $attribute): object
    {
        return new Node\Join(
            table: $attribute->table,
            condition: $attribute->condition,
            type: $attribute->type ?? 'INNER'
        );
    }

    protected function getSupportedAttributeClass(): string
    {
        return Attribute\Join::class;
    }
}
