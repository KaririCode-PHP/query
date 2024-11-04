<?php

declare(strict_types=1);

namespace KaririCode\Query\Mapper\Converter;

use KaririCode\Query\Attribute;
use KaririCode\Query\Expression\Node;

final class UseIndexConverter extends AbstractAttributeConverter
{
    public function convert(object $attribute): object
    {
        return new Node\UseIndex(
            indexes: $attribute->indexes
        );
    }

    protected function getSupportedAttributeClass(): string
    {
        return Attribute\UseIndex::class;
    }
}
