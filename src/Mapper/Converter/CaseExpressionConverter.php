<?php

declare(strict_types=1);

namespace KaririCode\Query\Mapper\Converter;

use KaririCode\Query\Attribute;
use KaririCode\Query\Expression\Node;

final class CaseExpressionConverter extends AbstractAttributeConverter
{
    public function convert(object $attribute): object
    {
        $node = new Node\CaseExpression();

        foreach ($attribute->cases as $case) {
            $node = $node->when($case['condition'], $case['result']);
        }

        if (null !== $attribute->else) {
            $node = $node->else($attribute->else);
        }

        if (null !== $attribute->alias) {
            $node = $node->as($attribute->alias);
        }

        return $node;
    }

    protected function getSupportedAttributeClass(): string
    {
        return Attribute\CaseExpression::class;
    }
}
