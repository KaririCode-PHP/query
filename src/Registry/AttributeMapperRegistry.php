<?php

declare(strict_types=1);

namespace KaririCode\Query\Registry;

use KaririCode\Query\Contract\AttributeConverter;
use KaririCode\Query\Contract\MapperConfigurationLoader;
use KaririCode\Query\Support\Mapper\ConverterFactory;
use KaririCode\Query\Support\Mapper\FileMapperConfigurationLoader;
use KaririCode\Query\Support\Mapper\MapperConfigurationValidator;

final class AttributeMapperRegistry
{
    private array $mappers = [];
    private static ?self $instance = null;

    private function __construct(
        private readonly MapperConfigurationLoader $configLoader = new FileMapperConfigurationLoader(),
        private readonly ConverterFactory $converterFactory = new ConverterFactory(),
        private readonly MapperConfigurationValidator $validator = new MapperConfigurationValidator()
    ) {
        $this->loadDefaultMappers();
    }

    public static function getInstance(): self
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function register(
        string $attributeClass,
        string $nodeClass,
        ?AttributeConverter $converter = null
    ): void {
        $this->mappers[$attributeClass] = [
            'nodeClass' => $nodeClass,
            'converter' => $converter,
        ];
    }

    public function getNodeClass(string $attributeClass): ?string
    {
        return $this->mappers[$attributeClass]['nodeClass'] ?? null;
    }

    public function getConverter(string $attributeClass): ?AttributeConverter
    {
        return $this->mappers[$attributeClass]['converter'] ?? null;
    }

    private function loadDefaultMappers(): void
    {
        try {
            $configurations = $this->configLoader->load();

            foreach ($configurations as $attributeClass => $config) {
                // Validate configuration
                $this->validator->validate($attributeClass, $config);

                // Create converter instance
                $converter = $this->converterFactory->createConverter($config['converter']);

                $this->register(
                    attributeClass: $attributeClass,
                    nodeClass: $config['nodeClass'],
                    converter: $converter
                );
            }
        } catch (\Throwable $e) {
            throw new \RuntimeException('Failed to load mapper configurations: ' . $e->getMessage(), 0, $e);
        }
    }

    private function __clone()
    {
    }

    public function __wakeup()
    {
        throw new \RuntimeException('Cannot unserialize singleton');
    }
}
