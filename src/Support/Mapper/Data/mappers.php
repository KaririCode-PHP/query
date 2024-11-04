<?php

declare(strict_types=1);

namespace KaririCode\Query\Config;

use KaririCode\Query\Attribute;
use KaririCode\Query\Expression\Node;
use KaririCode\Query\Mapper\Converter;

return [
    // Basic Structure
    Attribute\Select::class => [
        'nodeClass' => Node\Select::class,
        'converter' => Converter\SelectConverter::class,
    ],
    Attribute\Table::class => [
        'nodeClass' => Node\Table::class,
        'converter' => Converter\TableConverter::class,
    ],
    Attribute\Join::class => [
        'nodeClass' => Node\Join::class,
        'converter' => Converter\JoinConverter::class,
    ],

    // Conditions
    Attribute\Where::class => [
        'nodeClass' => Node\Where::class,
        'converter' => Converter\WhereConverter::class,
    ],
    Attribute\GroupBy::class => [
        'nodeClass' => Node\GroupBy::class,
        'converter' => Converter\GroupByConverter::class,
    ],
    Attribute\Having::class => [
        'nodeClass' => Node\Having::class,
        'converter' => Converter\HavingConverter::class,
    ],

    // Ordering and Limits
    Attribute\OrderBy::class => [
        'nodeClass' => Node\OrderBy::class,
        'converter' => Converter\OrderByConverter::class,
    ],
    Attribute\Limit::class => [
        'nodeClass' => Node\Limit::class,
        'converter' => Converter\LimitConverter::class,
    ],
    Attribute\Offset::class => [
        'nodeClass' => Node\Offset::class,
        'converter' => Converter\OffsetConverter::class,
    ],

    // Aggregations and Functions
    Attribute\Aggregate::class => [
        'nodeClass' => Node\Aggregate::class,
        'converter' => Converter\AggregateConverter::class,
    ],
    Attribute\Window::class => [
        'nodeClass' => Node\Window::class,
        'converter' => Converter\WindowConverter::class,
    ],

    // Advanced Features
    Attribute\Distinct::class => [
        'nodeClass' => Node\Distinct::class,
        'converter' => Converter\DistinctConverter::class,
    ],
    Attribute\Union::class => [
        'nodeClass' => Node\Union::class,
        'converter' => Converter\UnionConverter::class,
    ],
    Attribute\WithRecursive::class => [
        'nodeClass' => Node\WithRecursive::class,
        'converter' => Converter\WithRecursiveConverter::class,
    ],

    // Indexes
    Attribute\IndexHint::class => [
        'nodeClass' => Node\IndexHint::class,
        'converter' => Converter\IndexHintConverter::class,
    ],
    Attribute\UseIndex::class => [
        'nodeClass' => Node\UseIndex::class,
        'converter' => Converter\UseIndexConverter::class,
    ],

    // Logical Expressions
    Attribute\Logical::class => [
        'nodeClass' => Node\Logical::class,
        'converter' => Converter\LogicalConverter::class,
    ],

    // Case Expressions
    Attribute\CaseExpression::class => [
        'nodeClass' => Node\CaseExpression::class,
        'converter' => Converter\CaseExpressionConverter::class,
    ],

    // Exists and Not Exists Conditions
    Attribute\Exists::class => [
        'nodeClass' => Node\Exists::class,
        'converter' => Converter\ExistsConverter::class,
    ],
    Attribute\NotExists::class => [
        'nodeClass' => Node\NotExists::class,
        'converter' => Converter\NotExistsConverter::class,
    ],

    // Raw SQL Expressions
    Attribute\Raw::class => [
        'nodeClass' => Node\Raw::class,
        'converter' => Converter\RawConverter::class,
    ],

    // Subquery Support
    Attribute\SubSelect::class => [
        'nodeClass' => Node\SubSelect::class,
        'converter' => Converter\SubSelectConverter::class,
    ],
];
