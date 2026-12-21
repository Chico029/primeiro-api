<!DOCTYPE html>
<html lang="PT-BR">

<head>
    <title>Cadastrar Produto</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
    <main class="container">

        <header class="cabecalho">
            <h1>Cadastrar Produto</h1>
            <p>Preencha as informações do produto.</p>
        </header>

        <div class="form-card">

            <p id="msg">Carregando produto...</p>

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

            fetch('produtos', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(dados)

            }).then(resposta => resposta.json()).then(resultado => {
                if (resultado.erro) {
                    msg.textContent = resultado.erro;
                } else {
                    msg.textContent = resultado.mensagem;

                    formulario.reset();
                }
            }).catch(erro => {
                msg.textContent = 'Erro ao cadastrar produto.'
            });
        });
    </script>
</body>

</html>