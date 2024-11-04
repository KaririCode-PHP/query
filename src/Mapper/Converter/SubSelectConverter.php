<?php

declare(strict_types=1);

namespace KaririCode\Query\Mapper\Converter;

use KaririCode\Query\Attribute;
use KaririCode\Query\Expression\Node;

final class SubSelectConverter extends AbstractAttributeConverter
{
    public function convert(object $attribute): object
    {
        return new Node\SubSelect(
            query: $attribute->query,
            alias: $attribute->alias
        );
    }

    protected function getSupportedAttributeClass(): string
    {
        return Attribute\SubSelect::class;
    }
}
