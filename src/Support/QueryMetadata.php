<?php

declare(strict_types=1);

namespace KaririCode\Query\Support;

use KaririCode\Query\Attribute\Table;

class QueryMetadata
{
    private array $methods = [];
    private array $classAttributes = [];
    private ?string $table = null;
    private ?\DateTimeImmutable $lastModified = null;

    public function __construct(
        private readonly string $class
    ) {
        $this->lastModified = new \DateTimeImmutable();
    }

    public function addClass(\ReflectionClass $reflection): void
    {
        foreach ($reflection->getAttributes() as $attribute) {
            $instance = $attribute->newInstance();
            $this->classAttributes[] = $instance;

            // Detecta atributo de tabela na classe
            if ($instance instanceof Table) {
                $this->table = $instance->name;
            }
        }
    }

    public function addMethod(\ReflectionMethod $method): void
    {
        $this->methods[$method->getName()] = new MethodMetadata(
            $method,
            $this->table
        );
    }

    public function getMethod(string $name): MethodMetadata
    {
        if (!isset($this->methods[$name])) {
            throw new \RuntimeException("Method $name not found in {$this->class}");
        }

        return $this->methods[$name];
    }

    public function getMethods(): array
    {
        return $this->methods;
    }

    public function getClassAttributes(): array
    {
        return $this->classAttributes;
    }

    public function getLastModified(): \DateTimeImmutable
    {
        return $this->lastModified;
    }
}
