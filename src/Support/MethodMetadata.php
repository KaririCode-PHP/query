<?php

declare(strict_types=1);

namespace KaririCode\Query\Support;

use KaririCode\Query\Attribute\Table;

class MethodMetadata
{
    private array $attributes = [];
    private array $parameters = [];
    private string $returnType;
    private bool $hasVariadicParameters = false;

    public function __construct(
        \ReflectionMethod $method,
        private readonly ?string $defaultTable = null
    ) {
        $this->processAttributes($method);
        $this->processParameters($method);
        $this->processReturnType($method);
    }

    private function processAttributes(\ReflectionMethod $method): void
    {
        $hasTableAttribute = false;

        foreach ($method->getAttributes() as $attribute) {
            $instance = $attribute->newInstance();
            $this->attributes[] = $instance;

            if ($instance instanceof Table) {
                $hasTableAttribute = true;
            }
        }

        // Adiciona tabela default se necessário
        if (!$hasTableAttribute && $this->defaultTable) {
            $this->attributes[] = new Table($this->defaultTable);
        }
    }

    private function processParameters(\ReflectionMethod $method): void
    {
        foreach ($method->getParameters() as $parameter) {
            $this->parameters[$parameter->getName()] = [
                'type' => $parameter->getType()?->getName(),
                'default' => $parameter->isDefaultValueAvailable()
                    ? $parameter->getDefaultValue()
                    : null,
                'isVariadic' => $parameter->isVariadic(),
                'isOptional' => $parameter->isOptional(),
                'position' => $parameter->getPosition(),
            ];

            if ($parameter->isVariadic()) {
                $this->hasVariadicParameters = true;
            }
        }
    }

    private function processReturnType(\ReflectionMethod $method): void
    {
        $this->returnType = $method->getReturnType()?->getName() ?? 'mixed';
    }

    public function getAttributes(): array
    {
        return $this->attributes;
    }

    public function getParameters(): array
    {
        return $this->parameters;
    }

    public function getReturnType(): string
    {
        return $this->returnType;
    }

    public function hasVariadicParameters(): bool
    {
        return $this->hasVariadicParameters;
    }
}
