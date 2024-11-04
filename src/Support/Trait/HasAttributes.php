<?php

namespace KaririCode\Query\Support\Trait;

trait HasAttributes
{
    protected function getMethodAttributes(string $method): array
    {
        $reflector = new \ReflectionMethod($this, $method);

        return array_map(
            fn ($attr) => $attr->newInstance(),
            $reflector->getAttributes()
        );
    }
}
