<?php

declare(strict_types=1);

namespace KaririCode\Query\Expression\Node;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Contract\Expression;

final class Window implements Expression
{
    public function __construct(
        private readonly string $function,
        private readonly string $field,
        private readonly array $partition = [],
        private readonly array $orderBy = [],
        private readonly ?string $frame = null
    ) {
    }

    public static function create(
        string $function,
        string $field,
        array $partition = [],
        array $orderBy = [],
        ?string $frame = null
    ): self {
        return new self($function, $field, $partition, $orderBy, $frame);
    }

    public function accept(Dialect $dialect): string
    {
        return $dialect->compileWindow(
            $this->function,
            $this->field,
            $this->partition,
            $this->orderBy,
            $this->frame
        );
    }

    public function getBindings(): array
    {
        return [];
    }
}
