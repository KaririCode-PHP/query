<?php

declare(strict_types=1);

namespace KaririCode\Query\Expression\Node;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Contract\Expression;
use KaririCode\Query\Expression\Trait\AggregateFunctionTrait;
use KaririCode\Query\Expression\Trait\CompilationTrait;
use KaririCode\Query\Expression\Trait\DateFunctionTrait;
use KaririCode\Query\Expression\Trait\ScalarFunctionTrait;
use KaririCode\Query\Expression\Trait\WindowFunctionTrait;

final class FunctionExp implements Expression
{
    use AggregateFunctionTrait;
    use WindowFunctionTrait;
    use DateFunctionTrait;
    use ScalarFunctionTrait;
    use CompilationTrait;

    private function __construct(
        private readonly string $type,
        private readonly string $name,
        private readonly array $arguments,
        private readonly ?array $options = null,
        private readonly ?string $alias = null
    ) {
    }

    public function accept(Dialect $dialect): string
    {
        $compiledArgs = $this->compileArguments($dialect);

        return match ($this->type) {
            self::TYPE_AGGREGATE => $this->compileAggregateFunction($dialect, $compiledArgs),
            self::TYPE_WINDOW => $this->compileWindowFunction($dialect, $compiledArgs),
            self::TYPE_DATE,
            self::TYPE_SCALAR => $this->compileGenericFunction($dialect, $compiledArgs),
            default => throw new \InvalidArgumentException("Unknown function type: {$this->type}")
        };
    }

    public function getBindings(): array
    {
        $bindings = [];
        foreach ($this->arguments as $arg) {
            if ($arg instanceof Expression) {
                $bindings = array_merge($bindings, $arg->getBindings());
            }
        }

        return $bindings;
    }
}
