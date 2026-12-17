<?php

require_once 'conexao.php';
header("content-Type: application/json; charset=utf8");

try {
    // Identificar o método http
    $metodo = $_SERVER['REQUEST_METHOD'];

    switch ($metodo) {
        case 'GET':

            if (isset($_GET['id'])) {
                $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

                if ($id == false || $id == null || $id <= 0) {
                    http_response_code(400);

                    echo json_encode([
                        'erro' => 'Id inválido'
                    ]);

                    break;
                }

                $sql = "SELECT * FROM produtos WHERE idproduto = :id";
                $consulta = $pdo->prepare($sql);
                $consulta->bindValue(':id', $id);
                $consulta->execute();

                $produto = $consulta->fetch(PDO::FETCH_ASSOC);

                if ($produto) {
                    echo json_encode($produto);
                } else {
                    http_response_code(404);

                    echo json_encode([
                        'erro' => 'Produto não encontrado'
                    ]);
                }
            } else {
                $sql = "SELECT * FROM produtos";
                $consulta = $pdo->query($sql);

                $produtos = $consulta->fetchAll(PDO::FETCH_ASSOC);

                echo json_encode($produtos);
            }

            break;
        default:
            http_response_code(405);

            echo json_encode([
                'erro' => 'Método não permitido'
            ]);
            break;
    }
} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        'erro' => "Erro ao consultar produtos."
    ]);
}
