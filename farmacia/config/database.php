<?php
// Simple PDO connection. Adjust credentials to your environment.
$host = '127.0.0.1';
$db   = 'mi_base_de_datos';
$user = 'mi_usuario';
$pass = 'mi_password';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // En producción, no mostrar detalles del error
    throw new PDOException($e->getMessage(), (int)$e->getCode());
}
