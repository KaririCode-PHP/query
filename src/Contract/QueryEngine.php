<?php

declare(strict_types=1);

namespace KaririCode\Query\Contracts;

use KaririCode\Query\Core\Support\QueryCollection;
use KaririCode\Query\Expressions\Expression;

interface QueryEngine
{
    public function select(array $fields): self;

    public function from(string $table, ?string $alias = null): self;

    public function join(string $table, string $condition, string $type = 'INNER'): self;

    public function where(string|Expression $condition): self;

    public function groupBy(array $fields): self;

    public function having(string|Expression $condition): self;

    public function orderBy(array|string $fields): self;

    public function paginate(int $page, int $perPage): self;

    public function withParams(array $params): self;

    public function execute(): QueryCollection;
}
