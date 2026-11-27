<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';
// kariricode/dotenv is a devkit.php tool: kcode installs it into .kcode/vendor/
require_once __DIR__ . '/../.kcode/vendor/autoload.php';

use KaririCode\Dotenv\DotenvFactory;

use function KaririCode\Dotenv\env;

use KaririCode\Query\Attribute\Aggregate;
use KaririCode\Query\Attribute\GroupBy;
use KaririCode\Query\Attribute\Having;
use KaririCode\Query\Attribute\Join;
use KaririCode\Query\Attribute\OrderBy;
use KaririCode\Query\Attribute\Query;
use KaririCode\Query\Attribute\Select;
use KaririCode\Query\Attribute\Table;
use KaririCode\Query\Attribute\Where;
use KaririCode\Query\Attribute\Window;
use KaririCode\Query\Database\ConnectionConfig;
use KaririCode\Query\Database\ConnectionPool;
use KaririCode\Query\Engine\QueryEngine;
use KaririCode\Query\Result\Collection;
use KaririCode\Query\Support\QueryFactory;

$dotenv = DotenvFactory::create(__DIR__ . '/../.env');
$dotenv->load();

#[Query('OrderAnalytics')]
class OrderAnalytics
{
    public function __construct(
        private readonly QueryEngine $engine
    ) {
    }

    #[Table('orders', 'o')]
    #[Select(['o.id', 'o.created_at', 'o.total'])]
    #[Join('order_items oi', 'oi.order_id = o.id')]
    #[Join('products p', 'p.id = oi.product_id')]
    #[Where('o.status = :status AND o.created_at BETWEEN :start_date AND :end_date')]
    #[Aggregate('COUNT', 'DISTINCT o.id', 'total_orders')]
    #[Aggregate('SUM', 'o.total', 'revenue')]
    #[GroupBy(['DATE_FORMAT(o.created_at, "%Y-%m")'])]
    #[Having('revenue >= :min_revenue')]
    #[OrderBy(['o.created_at DESC'])]
    public function monthlyRevenue(
        array $statuses,
        float $minRevenue,
        DateTimeInterface $startDate,
        DateTimeInterface $endDate
    ): Collection {
        // Add debugging to see the generated SQL
        $query = $this->engine->withParams([
            'status' => $statuses[0], // Modified to use first status since we're using = not IN
            'min_revenue' => $minRevenue,
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
        ]);

        // Print the SQL and parameters before execution
        echo 'Generated SQL: ' . $query->toSql() . "\n";
        echo 'Parameters: ' . print_r($query->getBindings(), true) . "\n";

        return $query->execute();
    }
}

#[Query('CustomerAnalytics')]
class CustomerAnalytics
{
    public function __construct(
        private readonly QueryEngine $engine
    ) {
    }

    #[Table('customers', 'c')]
    #[Select([
        'c.id',
        'c.name',
        'c.email',
        'DATE_FORMAT(first_order.created_at, "%Y-%m") as cohort',
    ])]
    #[Join('orders o', 'o.customer_id = c.id')]
    #[Join(
        '(SELECT customer_id, MIN(created_at) as created_at FROM orders GROUP BY customer_id) first_order',
        'first_order.customer_id = c.id'
    )]
    #[Aggregate('COUNT', 'DISTINCT o.id', 'total_orders')]
    #[Aggregate('SUM', 'o.total', 'total_spent')]
    #[Window(
        function: 'ROW_NUMBER',
        partition: ['DATE_FORMAT(first_order.created_at, "%Y-%m")'],
        orderBy: ['total_spent' => 'DESC'],
        alias: 'customer_rank'
    )]
    #[GroupBy(['c.id', 'c.name', 'c.email', 'first_order.created_at'])]
    #[Having('total_orders > 0')]
    #[OrderBy(['cohort ASC', 'total_spent DESC'])]
    public function cohortAnalysis(DateTimeInterface $startDate): Collection
    {
        return $this->engine
            ->withParams(['start_date' => $startDate->format('Y-m-d')])
            ->execute();
    }
}
$configs = [
    'mysql' => new ConnectionConfig(
        driver: 'mysql',
        host: env('MYSQL_HOST'),
        database: env('MYSQL_DATABASE'),
        username: env('MYSQL_USER'),
        password: env('MYSQL_PASSWORD'),
        port: env('MYSQL_PORT')
    ),
    // 'postgres' => new ConnectionConfig(
    //     driver: 'pgsql',
    //     host: env('POSTGRES_HOST'),
    //     database: env('POSTGRES_DB'),
    //     username: env('POSTGRES_USER'),
    //     password: env('POSTGRES_PASSWORD'),
    //     port: (int) env('POSTGRES_PORT')
    // ),
    // 'sqlite' => new ConnectionConfig(
    //     driver: 'sqlite',
    //     database: __DIR__ . '/../' . env('SQLITE_DB')
    // ),
];

$pool = new ConnectionPool(maxConnections: 10);

// Testar cada conexão
foreach ($configs as $driver => $config) {
    try {
        echo "Testing $driver connection:\n";

        // Obtém conexão do pool
        $connection = $pool->get($config);

        // Test database connection first
        try {
            $connection->execute('SELECT 1');
            echo "Database connection successful\n";
        } catch (Exception $e) {
            echo 'Database connection failed: ' . $e->getMessage() . "\n";
            continue;
        }

        // Cria factory com a conexão
        $factory = new QueryFactory(
            connectionName: $connection->getName(),
            dialect: $connection->getDialect(),
            processor: $connection->getProcessor()
        );

        // Cria instâncias das classes de análise
        $orderAnalytics = $factory->create(OrderAnalytics::class);
        $customerAnalytics = $factory->create(CustomerAnalytics::class);

        // Testa análise de receita mensal
        $monthlyRevenue = $orderAnalytics->monthlyRevenue(
            statuses: ['completed'],
            minRevenue: 500.00,
            startDate: new DateTime('2023-01-01'),
            endDate: new DateTime('2023-06-01')
        );

        echo "\nMonthly Revenue Results:\n";
        print_r($monthlyRevenue->toArray());

        // Testa análise de cohort
        $cohortAnalysis = $customerAnalytics->cohortAnalysis(
            startDate: new DateTime('2023-01-01')
        );

        echo "\nCohort Analysis Results:\n";
        print_r($cohortAnalysis->toArray());

        // Testa transação
        $connection->transaction(function () use ($orderAnalytics, $customerAnalytics) {
            // Executa múltiplas queries em uma transação
            $orderAnalytics->monthlyRevenue(
                statuses: ['completed'],
                minRevenue: 1000.00,
                startDate: new DateTime('-3 months'),
                endDate: new DateTime()
            );

            $customerAnalytics->cohortAnalysis(
                startDate: new DateTime('-3 months')
            );
        });

        // Libera conexão de volta para o pool
        $pool->release($connection);

        echo "\nSuccessfully tested $driver connection\n";
    } catch (Throwable $e) {
        echo "Error testing $driver: " . $e->getMessage() . "\n";
        echo $e->getTraceAsString() . "\n";
    }

    echo "\n-------------------\n\n";
}
