<?php

declare(strict_types=1);

namespace KaririCode\Query\Mapper\Converter;

use KaririCode\Query\Attribute;
use KaririCode\Query\Expression\Node;

final class WindowConverter extends AbstractAttributeConverter
{
    public function convert(object $attribute): object
    {
        return new Node\Window(
            function: $attribute->function,
            field: $attribute->field,
            partition: $attribute->partition,
            orderBy: $attribute->orderBy,
            frame: $attribute->frame,
        );
    }

    protected function getSupportedAttributeClass(): string
    {
        return Attribute\Window::class;
    }
}
