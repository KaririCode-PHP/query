<?php

declare(strict_types=1);

namespace KaririCode\Query\Database\Dialect;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Database\Dialect\Trait\AdvancedQueryTrait;
use KaririCode\Query\Database\Dialect\Trait\AggregateFunctionTrait;
use KaririCode\Query\Database\Dialect\Trait\BasicDialectTrait;
use KaririCode\Query\Database\Dialect\Trait\ComparisonTrait;
use KaririCode\Query\Database\Dialect\Trait\FunctionTrait;
use KaririCode\Query\Database\Dialect\Trait\QueryStructureTrait;
use KaririCode\Query\Database\Dialect\Trait\WindowFunctionTrait;

class PostgresDialect implements Dialect
{
    use BasicDialectTrait;
    use AggregateFunctionTrait;
    use WindowFunctionTrait;
    use ComparisonTrait;
    use QueryStructureTrait;
    use AdvancedQueryTrait;
    use FunctionTrait;

    public function quoteIdentifier(string $identifier): string
    {
        if ('*' === $identifier) {
            return $identifier;
        }

        if (str_contains($identifier, '.')) {
            return implode('.', array_map(
                fn ($part) => $this->quoteIdentifier($part),
                explode('.', $identifier)
            ));
        }

        return '"' . str_replace('"', '""', $identifier) . '"';
    }

    public function quoteString(string $value): string
    {
        return "'" . str_replace("'", "''", $value) . "'";
    }

    public function formatBoolean(bool $value): string
    {
        return $value ? 'true' : 'false';
    }

    public function formatDate(\DateTimeInterface $value): string
    {
        return $value->format('Y-m-d H:i:s');
    }

    public function formatArray(array $value): string
    {
        return "'" . json_encode($value) . "'::jsonb";
    }

    public function compileDistinct(array $fields = []): string
    {
        // PostgreSQL supports both `DISTINCT` and `DISTINCT ON`
        if (!empty($fields)) {
            return 'DISTINCT ON (' . implode(', ', array_map(
                fn ($field) => $this->quoteIdentifier($field),
                $fields
            )) . ')';
        }

        return 'DISTINCT';
    }

    public function compileLimit(int $value): string
    {
        return "LIMIT $value";
    }

    public function compileOffset(int $value): string
    {
        return "OFFSET $value";
    }

    public function compileWithRecursive(string $name, string $query): string
    {
        return "WITH RECURSIVE $name AS ($query)";
    }

    public function compileCase(array $cases, $else = null, ?string $alias = null): string
    {
        $caseSql = 'CASE';

        foreach ($cases as [$condition, $result]) {
            $caseSql .= " WHEN {$condition} THEN {$result}";
        }

        if (null !== $else) {
            $caseSql .= " ELSE {$else}";
        }

        $caseSql .= ' END';

        if ($alias) {
            $caseSql .= " AS {$alias}";
        }

        return $caseSql;
    }

    public function compileLock(bool $forUpdate = true, array $tables = []): string
    {
        $sql = $forUpdate ? 'FOR UPDATE' : 'FOR SHARE';
        if (!empty($tables)) {
            $sql .= ' OF ' . implode(', ', $tables);
        }

        return $sql;
    }

    public function compileUseIndex(array $indexes): string
    {
        return ''; // PostgreSQL does not support  USE INDEX
    }

    public function compileForceIndex(array $indexes): string
    {
        return ''; // PostgreSQL does not support hints
    }

    public function compileIgnoreIndex(array $indexes): string
    {
        return ''; // PostgreSQL does not support  hints
    }

    public function supportsSavepoints(): bool
    {
        return true;
    }

    public function supportsDistinctOn(): bool
    {
        return true; // PostgreSQL supports DISTINCT ON
    }

    public function supportsIndexHints(): bool
    {
        return false; // PostgreSQL does not support index hints like USE, FORCE, and IGNORE
    }

    public function supportsNullsOrderBy(): bool
    {
        return true;
    }
}
