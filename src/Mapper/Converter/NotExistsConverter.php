<?php

declare(strict_types=1);

namespace KaririCode\Query\Mapper\Converter;

use KaririCode\Query\Attribute;
use KaririCode\Query\Expression\Node;

final class NotExistsConverter extends AbstractAttributeConverter
{
    public function convert(object $attribute): object
    {
        return new Node\NotExists(
            expression: $attribute->expression
        );
    }

    protected function getSupportedAttributeClass(): string
    {
        return Attribute\NotExists::class;
    }
}
