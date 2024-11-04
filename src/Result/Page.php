<?php

declare(strict_types=1);

namespace KaririCode\Query\Result;

final class Page
{
    public readonly int $lastPage;
    public readonly int $from;
    public readonly int $to;

    public function __construct(
        public readonly Collection $items,
        public readonly int $total,
        public readonly int $currentPage,
        public readonly int $perPage
    ) {
        $this->lastPage = (int) ceil($total / $perPage);
        $this->from = ($currentPage - 1) * $perPage + 1;
        $this->to = min($currentPage * $perPage, $total);
    }

    public function hasPages(): bool
    {
        return $this->lastPage > 1;
    }

    public function hasMorePages(): bool
    {
        return $this->currentPage < $this->lastPage;
    }

    public function isFirstPage(): bool
    {
        return 1 === $this->currentPage;
    }

    public function isLastPage(): bool
    {
        return $this->currentPage === $this->lastPage;
    }

    public function toArray(): array
    {
        return [
            'data' => $this->items->toArray(),
            'meta' => [
                'current_page' => $this->currentPage,
                'last_page' => $this->lastPage,
                'from' => $this->from,
                'to' => $this->to,
                'total' => $this->total,
                'per_page' => $this->perPage,
            ],
        ];
    }
}
