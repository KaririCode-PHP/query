<?php

declare(strict_types=1);

namespace KaririCode\Query\Mapper\Converter;

use KaririCode\Query\Attribute;
use KaririCode\Query\Expression\Node;

final class IndexHintConverter extends AbstractAttributeConverter
{
    public function convert(object $attribute): object
    {
        return new Node\IndexHint(
            index: $attribute->index,
            type: $attribute->type
        );
    }

    protected function getSupportedAttributeClass(): string
    {
        return Attribute\IndexHint::class;
    }
}
