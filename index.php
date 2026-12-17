<!DOCTYPE html>
<html lang="pt-br">

<head>
    <title>Consumindo API</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        #msg {
            color: #ff0000;
        }
    </style>
</head>

<body>
    <h1>Catálogo de produtos</h1>
    <p>Produtos carregados através de nossa API:</p>

    <table border="1">
        <thead>
            <th>ID</th>
            <th>Nome</th>
            <th>Preço</th>
            <th>Categoria</th>
            <th>Quantidade</th>
            <th>Total</th>
            <th>Ações</th>
        </thead>
        <tbody id="produtos">

        </tbody>
    </table>

    <p id="msg"></p>

    <script>
        fetch('produtos').then(resposta => {
            if (!resposta.ok) {
                throw new Error("Erro ao consultar a API");
            }

            return resposta.json();
        }).then(produtos => {
            const tabela = document.getElementById('produtos');

            produtos.forEach(produto => {
                const linha = tabela.insertRow();

                linha.insertCell().textContent = produto.idproduto;
                linha.insertCell().textContent = produto.nome;
                linha.insertCell().textContent = 'R$' + produto.preco.replaceAll(".", ",");
                linha.insertCell().textContent = produto.categoria;
                linha.insertCell().textContent = produto.quantidade; 
                linha.insertCell().textContent = 'R$' + (produto.quantidade * produto.preco).toFixed(2).replaceAll(".", ","); 
                
                const colunaBtn = linha.insertCell();

                colunaBtn.innerHTML = `
                 <a href="editar.php?id=${produto.idproduto}"> Editar </a>
                `;
            });
        }).catch(erro => 
            document.getElementById('msg').textContent = "Não foi possível carregar os produtos."
        );
    </script>
</body>

</html>