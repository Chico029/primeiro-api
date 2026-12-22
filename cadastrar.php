<!DOCTYPE html>
<html lang="pt-br">

<head>
    <title>Cadastrar Produto</title>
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
            display: none;
            margin-top: 15px;
            padding: 13px 15px;
            border-radius: 7px;
            font-size: 14px;
        }

        #msg.sucesso {
            display: block;
            color: #15956b;
            background: #eaf8f1;
            border-left: 4px solid #15956b;
        }

        #msg.erro {
            display: block;
            color: #d32f2f;
            background: #fff0f0;
            border-left: 4px solid #e53935;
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
            <h1>Cadastrar Produto</h1>
            <p>Preencha as informações do produto.</p>
        </header>

        <div class="form-card">

            <form id="form-cadastro">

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
                    <button type="submit">Cadastrar Produto</button>
                    <a href="index.php" class="btn-voltar">Voltar</a>
                </div>

            </form>

            <p id="msg"></p>

        </div>

    </main>

    <script>
        const formulario = document.getElementById('form-cadastro');
        const msg = document.getElementById('msg');

        formulario.addEventListener('submit', function(evento) {
            evento.preventDefault();

            const dados = {
                nome: document.getElementById('nome').value,
                preco: Number(document.getElementById('preco').value),
                categoria: document.getElementById('categoria').value,
                quantidade: Number(document.getElementById('quantidade').value)
            };

            msg.className = '';
            msg.style.display = 'block';
            msg.textContent = 'Cadastrando produto...';

            fetch('produtos', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(dados)

                })
                .then(resposta => {
                    if (!resposta.ok) {
                        throw new Error('Erro ao cadastrar produto.');
                    }

                    return resposta.json();
                })
                .then(resultado => {
                    if (resultado.erro) {
                        msg.textContent = resultado.erro;
                        msg.classList.add('erro');
                    } else {
                        msg.textContent = resultado.mensagem;
                        msg.classList.add('sucesso');

                        formulario.reset();
                    }
                })
                .catch(erro => {
                    msg.textContent = erro.message || 'Erro ao cadastrar produto.';
                    msg.classList.add('erro');
                });
        });
    </script>

</body>

</html>