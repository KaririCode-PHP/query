<?php

declare(strict_types=1);

namespace KaririCode\Query\Support;

use KaririCode\Query\Contract\AttributeReader as Reader;

final class AttributeReader implements Reader
{
    private array $classCache = [];
    private array $methodCache = [];

    public function getAttribute(array $attributes, string $class): ?object
    {
        $found = $this->getAttributes($attributes, $class);

        return $found[0] ?? null;
    }

    public function getAttributes(array $attributes, string $class): array
    {
        return array_filter(
            $attributes,
            fn ($attr) => $attr instanceof $class
        );
    }

    public function read(string $class, ?string $method = null): array
    {
        if (null === $method) {
            return $this->readClass($class);
        }

        return $this->readMethod($class, $method);
    }

    private function readClass(string $class): array
    {
        if (isset($this->classCache[$class])) {
            return $this->classCache[$class];
        }

        $reflection = new \ReflectionClass($class);
        $attributes = array_map(
            fn ($attr) => $attr->newInstance(),
            $reflection->getAttributes()
        );

        return $this->classCache[$class] = $attributes;
    }

    private function readMethod(string $class, string $method): array
    {
        $key = "{$class}::{$method}";

        if (isset($this->methodCache[$key])) {
            return $this->methodCache[$key];
        }

        $reflection = new \ReflectionMethod($class, $method);
        $attributes = array_map(
            fn ($attr) => $attr->newInstance(),
            $reflection->getAttributes()
        );

        return $this->methodCache[$key] = $attributes;
    }
}
