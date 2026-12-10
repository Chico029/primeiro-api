<!DOCTYPE html>
<html lang="pt-br">

<head>
    <title>Consumindo API</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
    <h1>Catálogo de produtos</h1>
    <p>Produtos carregados através de nossa API:</p>

    <table border="1">
        <thead>
            <th>ID</th>
            <th>Nome</th>
            <th>Preço</th>
        </thead>
        <tbody id="produtos">

        </tbody>
    </table>

    <script>
        fetch('api.php').then(resposta => resposta.json()).then(produtos => {
            const tabela = document.getElementById('produtos');

            produtos.forEach(produto => {
                const linha = tabela.insertRow();
                linha.insertCell().textContent = produto.id;
                linha.insertCell().textContent = produto.nome;
                linha.insertCell().textContent = 'R$' + produto.preco.toFixed(2).replaceAll(".", ",");
            });
        });
    </script>
</body>

</html>