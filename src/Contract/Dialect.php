<?php

declare(strict_types=1);

namespace KaririCode\Query\Contract;

use KaririCode\Query\Contract\Dialect\AdvancedQueryDialect;
use KaririCode\Query\Contract\Dialect\AggregateFunctionDialect;
use KaririCode\Query\Contract\Dialect\BasicDialect;
use KaririCode\Query\Contract\Dialect\CaseExpressionDialect;
use KaririCode\Query\Contract\Dialect\ComparisonDialect;
use KaririCode\Query\Contract\Dialect\FunctionDialect;
use KaririCode\Query\Contract\Dialect\IndexDialect;
use KaririCode\Query\Contract\Dialect\LimitOffsetDialect;
use KaririCode\Query\Contract\Dialect\QueryStructureDialect;
use KaririCode\Query\Contract\Dialect\RecursiveQueryDialect;
use KaririCode\Query\Contract\Dialect\WindowFunctionDialect;

interface Dialect extends
    BasicDialect,
    AggregateFunctionDialect,
    WindowFunctionDialect,
    ComparisonDialect,
    QueryStructureDialect,
    AdvancedQueryDialect,
    FunctionDialect,
    IndexDialect,
    LimitOffsetDialect,
    RecursiveQueryDialect,
    CaseExpressionDialect
{
    public function supportsSavepoints(): bool;

    public function supportsDistinctOn(): bool;

    public function supportsIndexHints(): bool;

    public function supportsNullsOrderBy(): bool;
}
