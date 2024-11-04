<?php
// examples/application.php

require_once __DIR__ . '/../vendor/autoload.php';

use KaririCode\Query\Attribute\{Query, Select, Join, Where, GroupBy, Having, OrderBy, Aggregate, Window};
use KaririCode\Query\Core\Engine\QueryBuilder;
use KaririCode\Query\Expression\Node\{Comparison, FunctionExp, Logical};
use KaririCode\Query\Database\Connection;
use KaririCode\Query\Database\ConnectionConfig;
use KaririCode\Query\Support\QueryFactory;

// 1. Abordagem usando Attributes
#[Query('Sales')]
class SalesAnalytics {
   public function __construct(
       private readonly QueryEngine $engine
   ) {}

   #[Select([
       'DATE_FORMAT(s.created_at, "%Y-%m") as month',
       's.status',
       #[Aggregate('COUNT', 'distinct s.id', 'total_sales')],
       #[Aggregate('SUM', 's.total', 'revenue')],
       #[Window('LAG', 'SUM(s.total)', 'previous_month_revenue', 
           partition: ['EXTRACT(YEAR FROM s.created_at)'],
           orderBy: ['EXTRACT(MONTH FROM s.created_at)']
       )]
   ])]
   #[Join('order_items oi', 'oi.sale_id = s.id')]
   #[Join('products p', 'p.id = oi.product_id')]
   #[Where('s.status IN (:statuses)')]
   #[GroupBy(['month', 's.status'])]
   #[Having('revenue > :min_revenue')]
   #[OrderBy(['month DESC', 'revenue DESC'])]
   public function monthlyRevenue(
       array $statuses,
       float $minRevenue,
       DateTimeInterface $startDate,
       DateTimeInterface $endDate
   ): QueryCollection {
       return $this->engine
           ->withParams([
               'statuses' => $statuses,
               'min_revenue' => $minRevenue,
               'start_date' => $startDate->format('Y-m-d'),
               'end_date' => $endDate->format('Y-m-d')
           ])
           ->execute();
   }

   #[Select(['p.category', 'p.name'])]
   #[Aggregate('COUNT', 'oi.id', 'total_sold')]
   #[Join('order_items oi', 'oi.product_id = p.id')]
   #[GroupBy(['p.category', 'p.name'])]
   #[Having('total_sold >= :min_sales')]
   #[OrderBy(['total_sold DESC'])]
   public function topProducts(int $minSales): QueryCollection {
       return $this->engine
           ->withParams(['min_sales' => $minSales])
           ->execute();
   }
}

// 2. Abordagem usando QueryBuilder diretamente
class ProductRepository {
   public function __construct(
       private readonly QueryBuilder $builder
   ) {}

   public function findActiveWithStock(): Collection {
       return $this->builder
           ->select(['p.id', 'p.name', 'p.price', 'st.quantity'])
           ->from('products', 'p')
           ->leftJoinOn('stock', 'st.product_id', 'p.id')
           ->whereEqual('p.active', true)
           ->whereNotNull('st.quantity')
           ->whereGreaterThan('st.quantity', 0)
           ->orderByDesc('p.created_at')
           ->execute();
   }

   public function searchByFilters(array $filters): Collection {
       return $this->builder
           ->select(['p.*', 'c.name as category'])
           ->from('products', 'p')
           ->leftJoinOn('categories', 'c.id', 'p.category_id')
           ->when(
               $filters['search'] ?? null,
               fn($q, $term) => $q->whereLike('p.name', "%{$term}%")
           )
           ->when(
               $filters['category'] ?? null,
               fn($q, $category) => $q->whereIn('p.category_id', (array)$category)
           )
           ->when(
               $filters['price_range'] ?? null,
               fn($q, $range) => $q->whereBetween('p.price', $range['min'], $range['max'])
           )
           ->latest()
           ->execute();
   }
}

// 3. Abordagem combinando Attributes com Builder
#[Query('CustomerAnalytics')]
class CustomerAnalytics {
   public function __construct(
       private readonly QueryEngine $engine,
       private readonly QueryBuilder $builder
   ) {}

   #[Select(['c.id', 'c.name'])]
   #[Aggregate('SUM', 'o.total', 'total_spent')]
   #[Join('orders o', 'o.customer_id = c.id')]
   #[GroupBy(['c.id', 'c.name'])]
   public function getHighValueCustomers(float $minSpent): Collection {
       return $this->engine
           ->withCriteria(
               $this->builder
                   ->having(Function::sum('o.total')->gt($minSpent))
                   ->orderByDesc('total_spent')
           )
           ->execute();
   }

   public function getCustomerSegments(): Collection {
       return $this->builder
           ->with('customer_metrics', fn($q) => 
               $q->select([
                   'customer_id',
                   Function::max('created_at', 'last_order'),
                   Function::count('*', 'order_count'),
                   Function::sum('total', 'total_spent')
               ])
               ->from('orders')
               ->groupBy(['customer_id'])
           )
           ->select([
               'c.name',
               'cm.order_count',
               'cm.total_spent',
               Window::rank()
                   ->partitionBy('segment')
                   ->orderBy(['total_spent' => 'DESC'])
                   ->as('segment_rank'),
               Function::when(
                   'cm.total_spent > 10000', 
                   "'VIP'",
                   Function::when(
                       'cm.total_spent > 5000',
                       "'Regular'",
                       "'Basic'"
                   )
               )->as('segment')
           ])
           ->from('customers', 'c')
           ->join('customer_metrics cm', 'cm.customer_id = c.id')
           ->orderByDesc('cm.total_spent')
           ->execute();
   }
}

// 4. Exemplo de uso com diferentes dialetos
$configs = [
   'mysql' => new ConnectionConfig(
       driver: 'mysql',
       host: 'localhost',
       database: 'test',
       username: 'root',
       password: 'secret',
       port: 3306
   ),
   'postgres' => new ConnectionConfig(
       driver: 'pgsql',
       host: 'localhost',
       database: 'test',
       username: 'postgres',
       password: 'secret',
       port: 5432
   )
];

foreach ($configs as $driver => $config) {
   $connection = new Connection($config);
   $factory = new QueryFactory($connection);
   
   // Mesmo código funciona em diferentes bancos
   $analytics = $factory->create(SalesAnalytics::class);
   
   $results = $analytics->monthlyRevenue(
       statuses: ['completed', 'paid'],
       minRevenue: 1000.00,
       startDate: new DateTime('-6 months'),
       endDate: new DateTime()
   );
   
   echo "Results from $driver:\n";
   print_r($results->toArray());
}

// 5. Exemplo com Transações
$connection->transaction(function() use ($analytics, $builder) {
   // Combina diferentes abordagens em uma transação
   $analytics->monthlyRevenue(...);
   
   $builder
       ->update('products')
       ->set(['status' => 'inactive'])
       ->where(Comparison::lt('stock', 1))
       ->execute();
});