<?php

declare(strict_types=1);

namespace KaririCode\Query\Engine;

use KaririCode\Query\Contract\Dialect;
use KaririCode\Query\Contract\Expression;
use KaririCode\Query\Contract\Processor;
use KaririCode\Query\Contract\QueryBuilder as QueryBuilderContract;
use KaririCode\Query\Core\Engine\QueryBuilder;
use KaririCode\Query\Registry\AttributeMapperRegistry;
use KaririCode\Query\Registry\QueryRegistry;
use KaririCode\Query\Result\Collection;
use KaririCode\Query\Support\MethodResolver;

final class QueryEngine
{
    private readonly MethodResolver $resolver;
    private readonly QueryAnalyzer $analyzer;
    private readonly QueryCompiler $compiler;
    private readonly QueryExecutor $executor;
    private array $params = [];
    private ?Expression $criteria = null;

    public function __construct(
        private readonly Processor $processor,
        private readonly Dialect $dialect,
        private readonly QueryRegistry $registry,
        private readonly AttributeMapperRegistry $mapperRegistry
    ) {
        $this->resolver = new MethodResolver();
        $this->analyzer = new QueryAnalyzer($mapperRegistry);
        $this->compiler = new QueryCompiler($dialect);
        $this->executor = new QueryExecutor($processor);
    }

    public function withParams(array $params): self
    {
        $clone = clone $this;
        $clone->params = $params;

        return $clone;
    }

    public function withCriteria(Expression $criteria): self
    {
        $clone = clone $this;
        $clone->criteria = $criteria;

        return $clone;
    }

    public function analyze(array $attributes): Expression
    {
        return $this->analyzer->analyze($attributes);
    }

    public function compile(Expression $expression): string
    {
        return $expression->accept($this->dialect);
    }

    public function execute(): Collection
    {
        if (null !== $this->criteria) {
            return $this->executeWithExpression($this->criteria);
        }

        $caller = $this->resolver->resolveCallingMethod();
        $metadata = $this->registry->getMethodMetadata(
            $caller['class'],
            $caller['method']
        );

        $expression = $this->analyzer->analyze($metadata->getAttributes());

        return $this->executeWithExpression($expression);
    }

    private function executeWithExpression(Expression $expression): Collection
    {
        $compiled = $this->compiler->compile($expression);

        return $this->executor->execute(
            $compiled['sql'],
            array_merge($expression->getBindings(), $this->params)
        );
    }

    public function toSql(): string
    {
        if (null !== $this->criteria) {
            return $this->compiler->compile($this->criteria)['sql'];
        }

        $caller = $this->resolver->resolveCallingMethod();
        $metadata = $this->registry->getMethodMetadata(
            $caller['class'],
            $caller['method']
        );

        $expression = $this->analyzer->analyze($metadata->getAttributes());

        return $this->compiler->compile($expression)['sql'];
    }

    public function getBindings(): array
    {
        if (null !== $this->criteria) {
            return array_merge(
                $this->criteria->getBindings(),
                $this->params
            );
        }

        $caller = $this->resolver->resolveCallingMethod();
        $metadata = $this->registry->getMethodMetadata(
            $caller['class'],
            $caller['method']
        );

        $expression = $this->analyzer->analyze($metadata->getAttributes());

        return array_merge($expression->getBindings(), $this->params);
    }

    public function newQuery(): QueryBuilderContract
    {
        return new QueryBuilder($this->dialect);
    }
}
