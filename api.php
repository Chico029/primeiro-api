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
                        'erro' => 'Id inválido.'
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
                        'erro' => 'Produto não encontrado.'
                    ]);
                }
            } else {
                $sql = "SELECT * FROM produtos";
                $consulta = $pdo->query($sql);

                $produtos = $consulta->fetchAll(PDO::FETCH_ASSOC);

                echo json_encode($produtos);
            }

            break;

        case 'PUT':
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

            // Recebe os dados enviados em json
            $json = file_get_contents('php://input');
            $dados = json_decode($json, true);

            if (!$id || !is_array($dados) || !isset($dados['nome'], $dados['preco'], $dados['categoria'], $dados['quantidade']) || trim($dados['nome']) == '' || trim($dados['categoria']) == '' || $dados['preco'] < 0 || $dados['quantidade'] < 0) {
                http_response_code(400);

                echo json_encode([
                    'erro' => 'Dados inválidos.'
                ]);

                break;
            }

            $sql = "UPDATE produtos SET nome = :nome, preco = :preco, categoria = :categoria, quantidade = :quantidade WHERE idproduto = :id";
            $update = $pdo->prepare($sql);
            $update->bindValue(':id', $id);
            $update->bindValue(':nome', $dados['nome']);
            $update->bindValue(':preco', $dados['preco']);
            $update->bindValue(':categoria', $dados['categoria']);
            $update->bindValue(':quantidade', $dados['quantidade']);
            $update->execute();

            echo json_encode([
                'msg' => 'Produto atualizado com sucesso!'
            ]);

            break;

        case 'POST':
            // Recebe os dados enviados em json
            $json = file_get_contents('php://input');
            $dados = json_decode($json, true);

            if (!is_array($dados) || !isset($dados['nome'], $dados['preco'], $dados['categoria'], $dados['quantidade'])) {
                http_response_code(400);

                echo json_encode([
                    'erro' => 'Dados incompletos.'
                ]);

                break;
            }

            if (trim($dados['nome']) == '' || trim($dados['categoria']) == '' || $dados['preco'] < 0 || $dados['quantidade'] < 0) {
                http_response_code(400);

                echo json_encode([
                    'erro' => 'Preencha os dados corretamente.'
                ]);

                break;
            }

            $sql = "INSERT INTO produtos (nome, preco, categoria, quantidade) VALUES
            (:nome, :preco, :categoria, :quantidade)";
            $insert = $pdo->prepare($sql);
            $insert->bindValue(':nome', $dados['nome']);
            $insert->bindValue(':preco', $dados['preco']);
            $insert->bindValue(':categoria', $dados['categoria']);
            $insert->bindValue(':quantidade', $dados['quantidade']);
            $insert->execute();

            http_response_code(201);

            echo json_encode([
                'mensagem' => 'Produto cadastrado com sucesso!'
            ]);

            break;

        case 'DELETE':
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

            if (!$id || $id <= 0) {
                http_response_code(400);

                echo json_encode([
                    'erro' => 'Id inválido.'
                ]);

                break;
            }

            $sql = "DELETE FROM produtos WHERE idproduto = :id";
            $delete = $pdo->prepare($sql);
            $delete->bindValue(':id', $id);
            $delete->execute();

            if ($delete->rowCount() > 0) {
                echo json_encode([
                    'mensagem' => 'Produto excluído com sucesso!'
                ]);
            } else {
                http_response_code(400);

                json_encode([
                    'erro' => 'Produto não encontrado.'
                ]);
            }

            break;

        default:
            http_response_code(405);

            echo json_encode([
                'erro' => 'Método não permitido.'
            ]);
            break;
    }
} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        'erro' => "Erro ao consultar produtos."
    ]);
}
