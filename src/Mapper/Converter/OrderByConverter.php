<?php

declare(strict_types=1);

namespace KaririCode\Query\Mapper\Converter;

use KaririCode\Query\Attribute;
use KaririCode\Query\Expression\Node;

final class OrderByConverter extends AbstractAttributeConverter
{
    public function convert(object $attribute): object
    {
        $orderByNodes = [];
        foreach ($attribute->fields as $field => $direction) {
            $orderByNodes[] = new Node\OrderBy(
                field: $field,
                direction: 'DESC' === strtoupper($direction) ? 'DESC' : 'ASC'
            );
        }

        return $orderByNodes;
    }

    protected function getSupportedAttributeClass(): string
    {
        return Attribute\OrderBy::class;
    }
}
