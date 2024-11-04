<?php

declare(strict_types=1);

namespace KaririCode\Query\Support\Mapper;

use KaririCode\Query\Contract\MapperConfigurationLoader;

final class FileMapperConfigurationLoader implements MapperConfigurationLoader
{
    public function __construct(
        private readonly string $configPath = __DIR__ . '/Data/mappers.php'
    ) {
    }

    public function load(): array
    {
        if (!file_exists($this->configPath)) {
            throw new \RuntimeException("Mapper configuration file not found: {$this->configPath}");
        }

        $config = require $this->configPath;

        if (!is_array($config)) {
            throw new \RuntimeException('Invalid mapper configuration format');
        }

        return $config;
    }
}
