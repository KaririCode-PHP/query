<?php

declare(strict_types=1);

namespace KaririCode\Query\Mapper\Converter;

use KaririCode\Query\Attribute;
use KaririCode\Query\Expression\Node;

final class LogicalConverter extends AbstractAttributeConverter
{
    public function convert(object $attribute): object
    {
        return new Node\Logical(
            expressions: $attribute->expressions,
            operator: $attribute->operator
        );
    }

    protected function getSupportedAttributeClass(): string
    {
        return Attribute\Logical::class;
    }
}
