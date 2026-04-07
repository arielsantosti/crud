<?php

declare(strict_types=1);

date_default_timezone_set('America/Sao_Paulo');

$tipobanco = 'mysql';
$server    = 'localhost';
$port      = '3306';
$database  = 'crud_php';
$user      = 'root';
$password  = '';

$dsn = "$tipobanco:host=$server;port=$port;dbname=$database;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET sql_mode='STRICT_ALL_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE'",
];

try {
    $conn = new PDO($dsn, $user, $password, $options);
} catch (PDOException $e) {
    error_log('[PDO] Falha de conexão: ' . $e->getMessage());
    http_response_code(500);
    exit('Erro de conexão com o banco de dados.');
}
?>
