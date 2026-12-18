<!DOCTYPE html>
<html lang="pt-br">

<head>
    <title>Editar Produto</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
    <h1>Editar Produto</h1>

    <p id="msg">Carregando produto...</p>

    <form id="form-edicao" hidden>
        <input type="hidden" id="id">

        <label for="nome">Nome</label>
        <input type="text" id="nome"> <br><br>

        <label for="preco">Preço</label>
        <input type="text" id="preco"> <br><br>

        <label for="categoria">Categoria</label>
        <input type="text" id="categoria"> <br><br>

        <label for="quantidade">Quantidade</label>
        <input type="text" id="quantidade"> <br><br>

        <button type="submit">Salvar Alterações</button>
        <a href="index.php">Voltar</a>
    </form>

    <script>
        const parametros = new URLSearchParams(window.location.search);
        const id = parametros.get('id');

        const msg = document.getElementById('msg');
        const formulario = document.getElementById('form-edicao');

        fetch('produtos/' + id).then(resposta => {
            if(!resposta.ok) {
                throw new Error('Produto não encontrado.');
            }

            return resposta.json();
        }).then(produto => {
            document.getElementById('id').value = produto.idproduto;
            document.getElementById('nome').value = produto.nome;
            document.getElementById('preco').value = produto.preco;
            document.getElementById('categoria').value = produto.categoria;
            document.getElementById('quantidade').value = produto.quantidade;

            formulario.hidden = false;
            msg.textContent = '';

        }).catch(erro => {
            msg.textContent = erro.message;
        });

        // Enviar dados do formulário para o endpoint de update

        formulario.addEventListener('submit', function(evento) {

            // Impedir o envio padrão do formulário
            evento.preventDefault();

            const dados = {
                nome: document.getElementById('nome').value,
                nome: document.getElementById('preco').value,
                nome: document.getElementById('categoria').value,
                nome: document.getElementById('quantidade').value
            };

            fetch('api/' + id, {
                method: 'PUT',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(dados)
            }).then(resposta => {
                if(!resposta.ok) {
                    throw new Error('Erro ao atualizar produto.');
                }

                return resposta.json();
            }).then(resultado => {
                msg.textContent = resultado.msg;
            }).catch(erro => {
                msg.textContent = erro.message;
            });
        })
    </script>
</body>

</html>