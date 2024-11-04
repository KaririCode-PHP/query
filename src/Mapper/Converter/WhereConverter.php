<?php

declare(strict_types=1);

namespace KaririCode\Query\Mapper\Converter;

use KaririCode\Query\Attribute;
use KaririCode\Query\Expression\Node;

final class WhereConverter extends AbstractAttributeConverter
{
    public function convert(object $attribute): object
    {
        var_dump($attribute);

        return new Node\Where(
            condition: $attribute->condition,
            boolean: $attribute->boolean ?? 'AND'
        );
    }

    protected function getSupportedAttributeClass(): string
    {
        return Attribute\Where::class;
    }
}
