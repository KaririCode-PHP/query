<?php

declare(strict_types=1);

namespace KaririCode\Query\Expression\Trait;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Contract\Expression;

trait CompilationTrait
{
    private function compileArguments(Dialect $dialect): string
    {
        return implode(', ', array_map(
            fn ($arg) => $arg instanceof Expression
                ? $arg->accept($dialect)
                : $dialect->formatValue($arg),
            $this->arguments
        ));
    }

    private function compileAggregateFunction(Dialect $dialect, string $args): string
    {
        return $dialect->compileAggregate(
            $this->name,
            $args,
            $this->alias,
            $this->options['filter'] ?? null
        );
    }

    private function compileWindowFunction(Dialect $dialect, string $args): string
    {
        return $dialect->compileWindow(
            $this->name,
            $args,
            $this->options['partition'] ?? [],
            $this->options['orderBy'] ?? [],
            $this->options['frame'] ?? null
        );
    }

    private function compileGenericFunction(Dialect $dialect, string $args): string
    {
        return $dialect->compileFunction(
            $this->name,
            $args,
            $this->alias,
            $this->options
        );
    }
}
