<?php

declare(strict_types=1);

namespace KaririCode\Query\Engine;

use KaririCode\Query\Contract\Expression;
use KaririCode\Query\Exceptions\QueryException;
use KaririCode\Query\Expression\Node\Aggregate;
use KaririCode\Query\Expression\Node\ComplexExpression;
use KaririCode\Query\Expression\Node\GroupBy;
use KaririCode\Query\Expression\Node\Having;
use KaririCode\Query\Expression\Node\Join;
use KaririCode\Query\Expression\Node\OrderBy;
use KaririCode\Query\Expression\Node\Select;
use KaririCode\Query\Expression\Node\Table;
use KaririCode\Query\Expression\Node\Where;
use KaririCode\Query\Expression\Node\Window;
use KaririCode\Query\Registry\AttributeMapperRegistry;

final class QueryAnalyzer
{
    /**
     * @var array<string, array<Expression>>
     */
    private array $expressionsByType = [];

    public function __construct(
        private readonly AttributeMapperRegistry $mapperRegistry,
    ) {
    }

    public function analyze(array $attributes): Expression
    {
        return $this->createComplexExpression(
            $this->convertAttributes($attributes)
        );
    }

    private function convertAttributes(array $attributes): array
    {
        $expressions = [];

        foreach ($attributes as $attribute) {
            $converter = $this->mapperRegistry->getConverter($attribute::class);

            if (null === $converter) {
                continue;
            }

            $result = $converter->convert($attribute);
            $expressions = array_merge(
                $expressions,
                is_array($result) ? $result : [$result]
            );
        }

        if (empty($expressions)) {
            throw QueryException::invalidQuery('No valid expressions generated from attributes');
        }

        return $expressions;
    }

    private function createComplexExpression(array $expressions): ComplexExpression
    {
        $this->expressionsByType = [];

        foreach ($expressions as $expr) {
            $this->categorizeExpression($expr);
        }

        $table = $this->getMainTable();

        return new ComplexExpression(
            select: $this->getSelectExpression(),
            table: $table,
            joins: $this->getExpressionsByType(Join::class),
            where: $this->getFirstExpression(Where::class),
            groupBy: $this->getFirstExpression(GroupBy::class),
            having: $this->getFirstExpression(Having::class),
            orderBy: $this->getFirstExpression(OrderBy::class),
            fields: $this->getAggregateAndWindowFields()
        );
    }

    private function categorizeExpression(Expression $expr): void
    {
        $type = $expr::class;
        $this->expressionsByType[$type] ??= [];
        $this->expressionsByType[$type][] = $expr;
    }

    private function getFirstExpression(string $type): ?Expression
    {
        return $this->expressionsByType[$type][0] ?? null;
    }

    private function getExpressionsByType(string $type): array
    {
        return $this->expressionsByType[$type] ?? [];
    }

    private function getMainTable(): Table
    {
        $table = $this->getFirstExpression(Table::class);

        if (null === $table) {
            throw QueryException::invalidQuery('No table defined for query');
        }

        return $table;
    }

    private function getSelectExpression(): Select
    {
        return $this->getFirstExpression(Select::class)
            ?? new Select(['*']);
    }

    private function getAggregateAndWindowFields(): array
    {
        return array_merge(
            $this->getExpressionsByType(Aggregate::class),
            $this->getExpressionsByType(Window::class)
        );
    }
}
