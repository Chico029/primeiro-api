<?php

include_once 'conexao.php';

header("content-Type: application/json; charset=utf8");

try {
    $sql = "SELECT * FROM produtos";
    $consulta = $pdo->query($sql);

    $produtos = $consulta->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($produtos);

} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        'erro' => "Erro ao consultar produtos."
    ]);
}