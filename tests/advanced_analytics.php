<?php
// examples/advanced_analytics.php

use KaririCode\Query\Attribute\{Query, Select, Join, Window};
use KaririCode\Query\Expression\Node\{FunctionExp, Comparison, Logical};

#[Query('Analytics')]
class AdvancedAnalytics {
    public function __construct(
        private readonly QueryEngine $engine,
        private readonly QueryBuilder $builder
    ) {}

    /**
     * Análise complexa de cohort de clientes com RFM (Recency, Frequency, Monetary)
     */
    public function customerCohortAnalysis(DateTimeInterface $startDate): Collection 
    {
        return $this->builder
            // Primeira CTE: Primeira compra de cada cliente
            ->with('first_purchases', fn($q) => 
                $q->select([
                    'customer_id',
                    FunctionExp::min('created_at', 'first_purchase'),
                    FunctionExp::dateFormat('created_at', 'Y-m', 'cohort_month')
                ])
                ->from('orders')
                ->where(Comparison::eq('status', 'completed'))
                ->groupBy(['customer_id'])
            )
            // Segunda CTE: Métricas RFM
            ->with('customer_rfm', fn($q) => 
                $q->select([
                    'o.customer_id',
                    FunctionExp::max('o.created_at', 'last_purchase'),
                    FunctionExp::count('o.id', 'frequency'),
                    FunctionExp::sum('o.total', 'monetary')
                ])
                ->from('orders', 'o')
                ->where(Comparison::eq('status', 'completed'))
                ->groupBy(['customer_id'])
            )
            // Terceira CTE: Cálculo de percentis
            ->with('rfm_scores', fn($q) => 
                $q->select([
                    'customer_id',
                    Window::ntile(4)
                        ->over()
                        ->partitionBy([])
                        ->orderBy('last_purchase DESC')
                        ->as('recency_score'),
                    Window::ntile(4)
                        ->over()
                        ->partitionBy([])
                        ->orderBy('frequency DESC')
                        ->as('frequency_score'),
                    Window::ntile(4)
                        ->over()
                        ->partitionBy([])
                        ->orderBy('monetary DESC')
                        ->as('monetary_score')
                ])
                ->from('customer_rfm')
            )
            // Query principal
            ->select([
                'c.id',
                'c.name',
                'c.email',
                'fp.cohort_month',
                'rfm.frequency',
                'rfm.monetary',
                FunctionExp::dateDiff('NOW()', 'rfm.last_purchase', 'DAY', 'days_since_last_purchase'),
                's.recency_score',
                's.frequency_score',
                's.monetary_score',
                // Cálculo do score RFM combinado
                FunctionExp::raw(
                    '(s.recency_score + s.frequency_score + s.monetary_score) / 3', 
                    'rfm_score'
                ),
                // Segmentação dinâmica
                FunctionExp::case()
                    ->when('rfm_score >= 3.5', "'Champions'")
                    ->when('rfm_score >= 2.5', "'Loyal Customers'")
                    ->when('rfm_score >= 1.5', "'Average'")
                    ->else("'At Risk'")
                    ->as('segment'),
                // Métricas de crescimento
                Window::lag('rfm.monetary', 1)
                    ->over()
                    ->partitionBy('fp.cohort_month')
                    ->orderBy('rfm.monetary DESC')
                    ->as('prev_monetary'),
                FunctionExp::raw(
                    '((rfm.monetary - LAG(rfm.monetary) OVER w) / LAG(rfm.monetary) OVER w) * 100',
                    'growth_rate'
                )
            ])
            ->from('customers', 'c')
            ->leftJoin('first_purchases fp', Comparison::eq('fp.customer_id', 'c.id'))
            ->leftJoin('customer_rfm rfm', Comparison::eq('rfm.customer_id', 'c.id'))
            ->leftJoin('rfm_scores s', Comparison::eq('s.customer_id', 'c.id'))
            ->window('w', fn($w) => 
                $w->partitionBy(['fp.cohort_month'])
                  ->orderBy(['rfm.monetary' => 'DESC'])
            )
            ->where(Comparison::gte('fp.first_purchase', $startDate))
            ->orderBy([
                'fp.cohort_month' => 'ASC',
                'rfm_score' => 'DESC'
            ])
            ->execute();
    }

    /**
     * Análise de funil de vendas com atributos
     */
    #[Select([
        'stage',
        #[Aggregate('COUNT', 'DISTINCT o.id', 'total')],
        #[Window(
            'LAG', 
            'COUNT(DISTINCT o.id)', 
            partition: ['EXTRACT(YEAR_MONTH FROM o.created_at)'],
            orderBy: ['stage']
        )],
        FunctionExp::raw(
            'ROUND(COUNT(DISTINCT o.id) / FIRST_VALUE(COUNT(DISTINCT o.id)) OVER w * 100, 2)',
            'conversion_rate'
        )
    ])]
    #[Join('order_stages os', 'os.order_id = o.id')]
    #[GroupBy(['stage'])]
    #[Window('w', partition: ['EXTRACT(YEAR_MONTH FROM o.created_at)'])]
    #[OrderBy(['stage ASC'])]
    public function salesFunnelAnalysis(): Collection 
    {
        return $this->engine->execute();
    }

    /**
     * Implementação do método usando combinação de abordagens
     */
    public function getCustomerLifetimeValue(): Collection 
    {
        // Usar builder para CTEs complexas
        $ltv = $this->builder
            ->with('customer_purchases', fn($q) => 
                $q->select([
                    'customer_id',
                    FunctionExp::sum('total', 'total_spent'),
                    FunctionExp::avg('total', 'avg_order_value'),
                    FunctionExp::count('id', 'purchase_count'),
                    FunctionExp::datediff(
                        FunctionExp::max('created_at'),
                        FunctionExp::min('created_at'),
                        'DAY',
                        'customer_lifetime'
                    )
                ])
                ->from('orders')
                ->where(Comparison::eq('status', 'completed'))
                ->groupBy(['customer_id'])
            );

        // Combinar com engine para aproveitar atributos
        return $this->engine
            ->withCriteria($ltv)
            ->select([
                'c.id',
                'c.name',
                'cp.total_spent',
                'cp.avg_order_value',
                'cp.purchase_count',
                FunctionExp::raw(
                    'cp.total_spent / NULLIF(cp.customer_lifetime, 0) * 365',
                    'annual_value'
                ),
                Window::rank()
                    ->over()
                    ->orderBy('annual_value DESC')
                    ->as('value_rank')
            ])
            ->from('customers', 'c')
            ->join('customer_purchases cp', 'cp.customer_id = c.id')
            ->orderByDesc('annual_value')
            ->execute();
    }
}