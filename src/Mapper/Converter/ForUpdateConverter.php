<?php

declare(strict_types=1);

namespace KaririCode\Query\Mapper\Converter;

use KaririCode\Query\Attribute;
use KaririCode\Query\Expression\Node;

final class ForUpdateConverter extends AbstractAttributeConverter
{
    public function convert(object $attribute): object
    {
        return new Node\ForUpdate(
            tables: $attribute->tables
        );
    }

    protected function getSupportedAttributeClass(): string
    {
        return Attribute\ForUpdate::class;
    }
}
