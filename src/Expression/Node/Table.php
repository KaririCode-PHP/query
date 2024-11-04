<?php

declare(strict_types=1);

namespace KaririCode\Query\Expression\Node;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Contract\Expression;

final class Table implements Expression
{
    public function __construct(
        private readonly string $name,
        private readonly ?string $alias = null,
        private readonly array $indexHints = []
    ) {
    }

    public function as(string $alias): self
    {
        return new self($this->name, $alias, $this->indexHints);
    }

    public function useIndex(array $indexes): self
    {
        return new self(
            $this->name,
            $this->alias,
            ['type' => 'USE', 'indexes' => $indexes]
        );
    }

    public function forceIndex(array $indexes): self
    {
        return new self(
            $this->name,
            $this->alias,
            ['type' => 'FORCE', 'indexes' => $indexes]
        );
    }

    public function ignoreIndex(array $indexes): self
    {
        return new self(
            $this->name,
            $this->alias,
            ['type' => 'IGNORE', 'indexes' => $indexes]
        );
    }

    public function accept(Dialect $dialect): string
    {
        $sql = $dialect->quoteIdentifier($this->name);

        if ($this->alias) {
            $sql = $dialect->alias($sql, $this->alias);
        }

        if (!empty($this->indexHints) && $dialect->supportsIndexHints()) {
            $indexes = $this->indexHints['indexes'];

            $sql .= ' ' . match ($this->indexHints['type']) {
                'USE' => $dialect->compileUseIndex($indexes),
                'FORCE' => $dialect->compileForceIndex($indexes),
                'IGNORE' => $dialect->compileIgnoreIndex($indexes),
                default => ''
            };
        }

        return $sql;
    }

    public function getBindings(): array
    {
        return [];
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getAlias(): ?string
    {
        return $this->alias;
    }

    public function getIndexHints(): array
    {
        return $this->indexHints;
    }
}
