<?php

$host = '127.0.0.1';
$dbname = 'api_produtos';
$username = 'root';
$password = '';
$charset = 'charset=utf8mb4';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;$charset", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die('Falha na conexão com o banco de dados.');
}