<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';
// kariricode/dotenv is a devkit.php tool: kcode installs it into .kcode/vendor/
require_once __DIR__ . '/../.kcode/vendor/autoload.php';

use KaririCode\Dotenv\DotenvFactory;

use function KaririCode\Dotenv\env;

use KaririCode\Query\Database\Connection;

$dotenv = DotenvFactory::create(__DIR__ . '/../.env');
$dotenv->load();

try {
    // Carrega as variáveis de ambiente
    $host = env('MYSQL_HOST');
    $database = env('MYSQL_DATABASE');
    $username = env('MYSQL_USER');
    $password = env('MYSQL_PASSWORD', 'root');
    $port = env('MYSQL_PORT');

    // Configura o DSN para o MySQL
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";

    // Cria a conexão com o PDO
    $pdo = new PDO($dsn, $username, $password);

    // Configura o PDO para lançar exceções em caso de erro
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connected successfully to MySQL database '$database' at '$host'\n";
} catch (PDOException $e) {
    // Captura e exibe o erro de conexão
    echo 'Connection failed: ' . $e->getMessage();
}

// Load environment variables
$host = env('POSTGRES_HOST');
$database = env('POSTGRES_DB');
$username = env('POSTGRES_USER');
$password = env('POSTGRES_PASSWORD');
$port = env('POSTGRES_PORT');

try {
    // Set up the DSN for PostgreSQL
    $dsn = "pgsql:host=$host;port=$port;dbname=$database";

    // Create the PDO connection
    $pdo = new PDO($dsn, $username, $password);

    // Set PDO to throw exceptions on errors
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connected successfully to PostgreSQL database '$database' at '$host:$port'\n";
} catch (PDOException $e) {
    // Catch and display the error
    echo 'Connection failed: ' . $e->getMessage();
}

try {
    $host = env('POSTGRES_HOST');
    // Caminho do banco de dados SQLite no ambiente local
    $pdo = new PDO('sqlite:./db/kariricode.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Conexão bem-sucedida ao banco de dados SQLite!\n";
} catch (PDOException $e) {
    echo 'Erro ao conectar ao banco de dados: ' . $e->getMessage();
}
