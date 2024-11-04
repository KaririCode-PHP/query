<?php

declare(strict_types=1);

namespace KaririCode\Query\Support\Mapper;

use KaririCode\Query\Contract\AttributeConverter;

final class ConverterFactory
{
    /**
     * Create a converter instance from configuration.
     */
    public function createConverter(string $converterClass): AttributeConverter
    {
        if (!class_exists($converterClass)) {
            throw new \RuntimeException("Converter class not found: $converterClass");
        }

        $converter = new $converterClass();

        if (!$converter instanceof AttributeConverter) {
            throw new \RuntimeException("Converter must implement AttributeConverter: $converterClass");
        }

        return $converter;
    }
}
