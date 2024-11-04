<?php

declare(strict_types=1);

namespace KaririCode\Query\Mapper\Converter;

use KaririCode\Query\Attribute;
use KaririCode\Query\Expression\Node;

final class GroupByConverter extends AbstractAttributeConverter
{
    public function convert(object $attribute): object
    {
        return new Node\GroupBy(
            fields: $attribute->fields
        );
    }

    protected function getSupportedAttributeClass(): string
    {
        return Attribute\GroupBy::class;
    }
}
