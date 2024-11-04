<?php

declare(strict_types=1);

namespace KaririCode\Query\Mapper\Converter;

use KaririCode\Query\Attribute;
use KaririCode\Query\Expression\Node;

final class AggregateConverter extends AbstractAttributeConverter
{
    public function convert(object $attribute): object
    {
        return new Node\Aggregate(
            function: $attribute->function,
            field: $attribute->field,
            alias: $attribute->alias ?? null,
            filter: $attribute->filter ?? null
        );
    }

    protected function getSupportedAttributeClass(): string
    {
        return Attribute\Aggregate::class;
    }
}
