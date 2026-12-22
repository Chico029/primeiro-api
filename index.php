<!DOCTYPE html>
<html lang="pt-br">

<head>
    <title>Catálogo de Produtos</title>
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
            background: #f4f6f9;
            color: #333;
            padding: 40px 20px;
        }

        .container {
            max-width: 1150px;
            margin: 0 auto;
        }

        /* CABEÇALHO */

        .cabecalho {
            margin-bottom: 30px;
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

        /* BOTÃO CADASTRAR */

        .btn-cadastrar {
            display: inline-block;
            margin-top: 5px;
            padding: 9px 16px;
            background: #06477f;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
            margin-top: 1%;
        }

        .btn-cadastrar:hover {
            background: #ff700d;
            transform: translateY(-2px);
        }

        /* TABELA */

        .tabela-container {
            background: #fff;
            border-radius: 12px;
            overflow-x: auto;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.07);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        thead {
            background: #06477f;
            color: #fff;
        }

        th {
            padding: 17px 15px;
            font-size: 14px;
            font-weight: 600;
            text-align: left;
            white-space: nowrap;
        }

        td {
            padding: 16px 15px;
            font-size: 14px;
            border-bottom: 1px solid #eee;
            color: #555;
        }

        tbody tr {
            transition: background 0.2s;
        }

        tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        tbody tr:hover {
            background: #eef5fb;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        /* COLUNAS */

        td:first-child {
            color: #06477f;
            font-weight: 600;
        }

        .preco {
            font-weight: 600;
            color: #333;
            white-space: nowrap;
        }

        .total {
            color: #15956b;
            font-weight: 700;
            white-space: nowrap;
        }

        .quantidade {
            font-weight: 600;
        }

        /* BOTÃO EDITAR */

        .btn-editar {
            display: inline-block;
            padding: 8px 15px;
            background: #06477f;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
            white-space: nowrap;
        }

        .btn-editar:hover {
            background: #ff700d;
            transform: translateY(-2px);
        }

        /* BOTÃO EXCLUIR */

        #btn-excluir {
            display: inline-block;
            padding: 8px 15px;
            background: #dc3545;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            white-space: nowrap;
        }

        #btn-excluir:hover {
            background: #b02a37;
            transform: translateY(-2px);
        }

        /* MENSAGEM */

        #msg {
            display: none;
            margin-top: 20px;
            padding: 14px 18px;
            background: #fff0f0;
            color: #d32f2f;
            border-left: 4px solid #e53935;
            border-radius: 6px;
            font-size: 14px;
        }

        /* RESPONSIVIDADE */

        @media (max-width: 600px) {
            body {
                padding: 25px 12px;
            }

            .cabecalho h1 {
                font-size: 24px;
            }

            .cabecalho p {
                font-size: 14px;
            }

            th,
            td {
                padding: 13px 12px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <header class="cabecalho">
            <h1>Catálogo de produtos</h1>
            <p>Produtos carregados através de nossa API:</p>

            <a href="cadastrar.php" class="btn-cadastrar">+ Cadastrar Produto</a>
        </header>

        <div class="tabela-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Preço</th>
                        <th>Categoria</th>
                        <th>Quantidade</th>
                        <th>Total</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody id="produtos">
                </tbody>
            </table>
        </div>

        <p id="msg"></p>

    </div>

    <script>
        fetch('produtos')
            .then(resposta => {
                if (!resposta.ok) {
                    throw new Error("Erro ao consultar a API");
                }

                return resposta.json();
            })
            .then(produtos => {
                const tabela = document.getElementById('produtos');

                produtos.forEach(produto => {
                    const linha = tabela.insertRow();

                    linha.insertCell().textContent = produto.idproduto;
                    linha.insertCell().textContent = produto.nome;

                    const preco = Number(produto.preco);

                    const colunaPreco = linha.insertCell();
                    colunaPreco.textContent = 'R$ ' + preco.toFixed(2).replace(".", ",");
                    colunaPreco.classList.add('preco');

                    linha.insertCell().textContent = produto.categoria;

                    const colunaQuantidade = linha.insertCell();
                    colunaQuantidade.textContent = produto.quantidade;
                    colunaQuantidade.classList.add('quantidade');

                    const total = produto.quantidade * preco;

                    const colunaTotal = linha.insertCell();
                    colunaTotal.textContent = 'R$ ' + total.toFixed(2).replace(".", ",");
                    colunaTotal.classList.add('total');

                    const colunaBtn = linha.insertCell();

                    colunaBtn.innerHTML = `
                        <a class="btn-editar" href="editar.php?id=${produto.idproduto}">
                            ✎ Editar
                        </a>

                        <button type="submit" id="btn-excluir">
                            ✕ Excluir
                        </button>
                    `;

                    const btnExcluir = colunaBtn.querySelector('#btn-excluir');

                    btnExcluir.addEventListener('click', function() {
                        const confirmar = confirm('Deseja realmente excluir o produto "' + produto.nome + '"? ');

                        if (!confirmar) {
                            return;
                        }

                        fetch('produtos/' + produto.idproduto, {
                            method: 'DELETE'
                        }).then(resposta => {
                            if (!resposta.ok) {
                                throw new Error('Erro ao excluir produto.');
                            }

                            return resposta.json();

                        }).then(resultado => {
                            alert(resultado.mensagem);

                            window.location.reload();
                        }).catch(erro => {
                            alert(erro.message);
                        });
                    });

                });
            })
            .catch(erro => {
                const mensagem = document.getElementById('msg');
                mensagem.textContent = "Não foi possível carregar os produtos.";
                mensagem.style.display = "block";
            });
    </script>

</body>

</html>