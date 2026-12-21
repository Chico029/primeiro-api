<!DOCTYPE html>
<html lang="pt-br">

<head>
    <title>Editar Produto</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f4f6f9;
            color: #333;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .container {
            width: 100%;
            max-width: 600px;
        }

        /* CABEÇALHO */

        .cabecalho {
            margin-bottom: 25px;
        }

        .cabecalho h1 {
            color: #06477f;
            font-size: 30px;
            margin-bottom: 8px;
        }

        .cabecalho p {
            color: #777;
            font-size: 15px;
        }

        /* FORMULÁRIO */

        .form-card {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.07);
        }

        .campo {
            display: flex;
            flex-direction: column;
            margin-bottom: 20px;
        }

        .campo label {
            color: #444;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .campo input {
            width: 100%;
            height: 45px;
            padding: 0 13px;
            border: 1px solid #dce1e7;
            border-radius: 7px;
            outline: none;
            font-size: 14px;
            color: #333;
            background: #fff;
            transition: 0.2s;
        }

        .campo input:focus {
            border-color: #06477f;
            box-shadow: 0 0 0 3px rgba(6, 71, 127, 0.10);
        }

        /* BOTÕES */

        .acoes {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 10px;
        }

        button {
            flex: 1;
            height: 44px;
            border: none;
            border-radius: 7px;
            background: #06477f;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #ff700d;
            transform: translateY(-2px);
        }

        .btn-voltar {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 44px;
            padding: 0 22px;
            border: 1px solid #dce1e7;
            border-radius: 7px;
            color: #555;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-voltar:hover {
            background: #f1f3f5;
            border-color: #06477f;
            color: #06477f;
        }

        /* MENSAGENS */

        #msg {
            margin-bottom: 18px;
            padding: 13px 15px;
            border-radius: 7px;
            font-size: 14px;
            color: #06477f;
            background: #eaf3fb;
            border-left: 4px solid #06477f;
        }

        #msg:empty {
            display: none;
        }

        #msg.erro {
            color: #d32f2f;
            background: #fff0f0;
            border-left-color: #e53935;
        }

        #msg.sucesso {
            color: #15956b;
            background: #eaf8f1;
            border-left-color: #15956b;
        }

        /* RESPONSIVIDADE */

        @media (max-width: 600px) {
            body {
                padding: 25px 12px;
            }

            .cabecalho h1 {
                font-size: 25px;
            }

            .form-card {
                padding: 22px 18px;
            }

            .acoes {
                flex-direction: column;
            }

            button,
            .btn-voltar {
                width: 100%;
                flex: none;
            }
        }
    </style>
</head>

<body>

    <main class="container">

        <header class="cabecalho">
            <h1>Editar Produto</h1>
            <p>Atualize as informações do produto cadastrado.</p>
        </header>

        <div class="form-card">

            <p id="msg">Carregando produto...</p>

            <form id="form-edicao" hidden>

                <input type="hidden" id="id">

                <div class="campo">
                    <label for="nome">Nome</label>
                    <input type="text" id="nome" placeholder="Digite o nome do produto" required>
                </div>

                <div class="campo">
                    <label for="preco">Preço</label>
                    <input type="number" id="preco" placeholder="Ex: 25.90" step="0.01" min="0" required>
                </div>

                <div class="campo">
                    <label for="categoria">Categoria</label>
                    <input type="text" id="categoria" placeholder="Digite a categoria" required>
                </div>

                <div class="campo">
                    <label for="quantidade">Quantidade</label>
                    <input type="number" id="quantidade" placeholder="Digite a quantidade" min="0" required>
                </div>

                <div class="acoes">
                    <button type="submit">Salvar Alterações</button>
                    <a href="index.php" class="btn-voltar">Voltar</a>
                </div>

            </form>

        </div>

    </main>

    <script>
        const parametros = new URLSearchParams(window.location.search);
        const id = parametros.get('id');

        const msg = document.getElementById('msg');
        const formulario = document.getElementById('form-edicao');

        if (!id) {
            msg.textContent = 'ID do produto não informado.';
            msg.classList.add('erro');
        } else {
            fetch('produtos/' + encodeURIComponent(id))
                .then(resposta => {
                    if (!resposta.ok) {
                        throw new Error('Produto não encontrado.');
                    }

                    return resposta.json();
                })
                .then(produto => {
                    document.getElementById('id').value = produto.idproduto;
                    document.getElementById('nome').value = produto.nome;
                    document.getElementById('preco').value = produto.preco;
                    document.getElementById('categoria').value = produto.categoria;
                    document.getElementById('quantidade').value = produto.quantidade;

                    formulario.hidden = false;
                    msg.textContent = '';
                })
                .catch(erro => {
                    msg.textContent = erro.message;
                    msg.classList.add('erro');
                });
        }

        // ENVIAR DADOS PARA ATUALIZAÇÃO

        formulario.addEventListener('submit', function(evento) {
            evento.preventDefault();

            const dados = {
                nome: document.getElementById('nome').value,
                preco: Number(document.getElementById('preco').value),
                categoria: document.getElementById('categoria').value,
                quantidade: Number(document.getElementById('quantidade').value)
            };

            msg.className = '';
            msg.textContent = 'Salvando alterações...';

            fetch('produtos/' + id, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(dados)
                })
                .then(resposta => {
                    if (!resposta.ok) {
                        throw new Error('Erro ao atualizar produto.');
                    }

                    return resposta.json();
                })
                .then(resultado => {
                    msg.textContent = resultado.msg || 'Produto atualizado com sucesso!';
                    msg.classList.add('sucesso');
                })
                .catch(erro => {
                    msg.textContent = erro.message;
                    msg.classList.add('erro');
                });
        });
    </script>

</body>

</html>