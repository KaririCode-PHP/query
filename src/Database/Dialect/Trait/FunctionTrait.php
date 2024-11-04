<?php

declare(strict_types=1);

namespace KaririCode\Query\Database\Dialect\Trait;

trait FunctionTrait
{
    public function compileFunction(
        string $name,
        string $arguments,
        ?string $alias = null,
        ?array $options = null
    ): string {
        $sql = strtoupper($name) . "($arguments)";

        return $alias ? $this->alias($sql, $alias) : $sql;
    }
}
