<?php

declare(strict_types=1);

namespace KaririCode\Query\Mapper\Converter;

use KaririCode\Query\Attribute;
use KaririCode\Query\Expression\Node;

final class LimitConverter extends AbstractAttributeConverter
{
    public function convert(object $attribute): object
    {
        return new Node\Limit(
            value: $attribute->value
        );
    }

    protected function getSupportedAttributeClass(): string
    {
        return Attribute\Limit::class;
    }
}
