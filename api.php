<?php

header("content-Type: application/json; charset=utf8");

$produtos = [
    ['id' => 1, 'nome' => 'Mouse USB', 'preco' => 35.00],
    ['id' => 2, 'nome' => 'Teclado', 'preco' => 75.60],
    ['id' => 3, 'nome' => 'Monitor', 'preco' => 849.99]
];

echo json_encode($produtos);