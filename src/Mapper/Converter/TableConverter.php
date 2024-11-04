<?php

declare(strict_types=1);

namespace KaririCode\Query\Mapper\Converter;

use KaririCode\Query\Attribute;
use KaririCode\Query\Expression\Node;

final class TableConverter extends AbstractAttributeConverter
{
    public function convert(object $attribute): object
    {
        return new Node\Table(
            name: $attribute->name,
            alias: $attribute->alias ?? null,
            indexHints: $attribute->indexHints ?? []
        );
    }

    protected function getSupportedAttributeClass(): string
    {
        return Attribute\Table::class;
    }
}
