<?php

declare(strict_types=1);

namespace KaririCode\Query\Support;

class MethodResolver
{
    public function resolveCallingMethod(): array
    {
        $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 3);

        return [
            'class' => $trace[2]['class'],
            'method' => $trace[2]['function'],
        ];
    }
}
