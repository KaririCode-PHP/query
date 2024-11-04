<?php

declare(strict_types=1);

namespace KaririCode\Query\Support\Mapper;

final class MapperConfigurationValidator
{
    /**
     * Validate mapper configuration entry.
     */
    public function validate(string $attributeClass, array $config): void
    {
        if (!isset($config['nodeClass'], $config['converter'])) {
            throw new \RuntimeException("Invalid mapper configuration for $attributeClass: missing required keys");
        }

        if (!class_exists($attributeClass)) {
            throw new \RuntimeException("Attribute class not found: $attributeClass");
        }

        if (!class_exists($config['nodeClass'])) {
            throw new \RuntimeException("Node class not found: {$config['nodeClass']}");
        }

        if (!class_exists($config['converter'])) {
            throw new \RuntimeException("Converter class not found: {$config['converter']}");
        }
    }
}
