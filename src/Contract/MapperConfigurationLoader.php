<?php

declare(strict_types=1);

namespace KaririCode\Query\Contract;

interface MapperConfigurationLoader
{
    /**
     * Load mapper configurations.
     *
     * @return array<string, array{nodeClass: string, converter: string}>
     */
    public function load(): array;
}
