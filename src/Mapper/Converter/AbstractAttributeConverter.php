<?php

declare(strict_types=1);

namespace KaririCode\Query\Mapper\Converter;

use KaririCode\Query\Contract\AttributeConverter;

abstract class AbstractAttributeConverter implements AttributeConverter
{
    public function supports(string $attributeClass): bool
    {
        return is_a($attributeClass, $this->getSupportedAttributeClass(), true);
    }

    abstract protected function getSupportedAttributeClass(): string;
}
