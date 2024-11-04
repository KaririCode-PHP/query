<?php

declare(strict_types=1);

namespace KaririCode\Query\Result;

final class Collection implements \Countable, \ArrayAccess, \IteratorAggregate
{
    public function __construct(
        private readonly array $items = []
    ) {
    }

    public function first(): mixed
    {
        return $this->items[0] ?? null;
    }

    public function last(): mixed
    {
        return end($this->items);
    }

    public function map(callable $callback): self
    {
        return new self(array_map($callback, $this->items));
    }

    public function filter(callable $callback): self
    {
        return new self(array_filter($this->items, $callback));
    }

    public function reduce(callable $callback, mixed $initial = null): mixed
    {
        return array_reduce($this->items, $callback, $initial);
    }

    public function pluck(string $key, ?string $keyBy = null): self
    {
        $results = [];

        foreach ($this->items as $item) {
            $value = $item[$key] ?? null;

            if (null !== $keyBy) {
                $keyValue = $item[$keyBy] ?? null;
                if (null !== $keyValue) {
                    $results[$keyValue] = $value;
                    continue;
                }
            }

            $results[] = $value;
        }

        return new self($results);
    }

    public function groupBy(string $key): self
    {
        $results = [];

        foreach ($this->items as $item) {
            $groupKey = $item[$key] ?? null;
            $results[$groupKey][] = $item;
        }

        return new self($results);
    }

    public function sum(string $key): int|float
    {
        return array_sum(array_column($this->items, $key));
    }

    public function avg(string $key): float
    {
        return $this->count() ? $this->sum($key) / $this->count() : 0.0;
    }

    public function min(string $key): int|float
    {
        return min(array_column($this->items, $key));
    }

    public function max(string $key): int|float
    {
        return max(array_column($this->items, $key));
    }

    public function count(): int
    {
        return count($this->items);
    }

    public function isEmpty(): bool
    {
        return empty($this->items);
    }

    public function toArray(): array
    {
        return $this->items;
    }

    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator($this->items);
    }

    public function offsetExists(mixed $offset): bool
    {
        return isset($this->items[$offset]);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->items[$offset];
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        if (null === $offset) {
            $this->items[] = $value;
        } else {
            $this->items[$offset] = $value;
        }
    }

    public function offsetUnset(mixed $offset): void
    {
        unset($this->items[$offset]);
    }
}
