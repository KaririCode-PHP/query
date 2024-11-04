<?php

declare(strict_types=1);

namespace KaririCode\Query\Database\Dialect\Trait;

use KaririCode\Query\Contract\Expression;
use KaririCode\Query\Contract\QueryBuilder;

trait AdvancedQueryTrait
{
    public function compileSubSelect(QueryBuilder $query, ?string $alias = null): string
    {
        $sql = '(' . $query->toSql() . ')';

        return $alias ? $this->alias($sql, $alias) : $sql;
    }

    public function compileUnion(array $queries, bool $all = false): string
    {
        return implode(
            $all ? ' UNION ALL ' : ' UNION ',
            array_map(fn ($q) => '(' . $q->toSql() . ')', $queries)
        );
    }

    public function compileWith(array $ctes): string
    {
        $parts = [];
        foreach ($ctes as $name => $query) {
            $parts[] = $this->quoteIdentifier($name) . ' AS (' . $query->toSql() . ')';
        }

        return 'WITH ' . implode(', ', $parts);
    }

    public function compileExists(Expression $expression): string
    {
        return 'EXISTS (' . $expression->accept($this) . ')';
    }
}
