<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estoque</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    
    <!-- <h1>Cadastro de itens</h1>
    <label for="">Nome do Produto</label>
    <input type="text">
    <br>
    <label for="">Categoria</label>
    <input type="text"> -->

    <main class="client-auth-container">
        <header class="client-auth-header">
            <h1 class="client-auth-title">Cadastro de itens</h1>
            <p class="client-auth-subtitle">Controle de estoque</p>
        </header>

        <div class="client-auth-panel">
            <form class="client-auth-form">
                <div class="client-form-group">
                    <label class="client-form-label" for="produto-nome">Nome do Produto</label>
                    <input type="text" id="produto-nome" name="nome" class="client-form-input"
                           placeholder="Digite o nome do produto" required>
                </div>

                <div class="client-form-group">
                    <label class="client-form-label" for="produto-categoria">Categoria</label>
                    <input type="text" id="produto-categoria" name="categoria" class="client-form-input"
                           placeholder="Digite a categoria" required>
                </div>

                <div class="client-form-group">
                    <label class="client-form-label" for="produto-quantidade">Quantidade</label>
                    <input type="text" id="produto-quantidade" name="quantidade" class="client-form-input"
                           placeholder="Digite a quantidade do produto" required>
                </div>

                <div class="client-form-group">
                    <label class="client-form-label" for="produto-valor">Valor</label>
                    <input type="text" id="produto-valor" name="valor" class="client-form-input"
                           placeholder="Digite o valor do produto" required>
                </div>

                <button type="submit" class="client-register-btn">Cadastrar</button>
            </form>
        </div>
    </main>

</body>
</html>

<?php
$servername = "localhost";
$username = "root"; 
$password = ""; // ou sua senha do MySQL
$dbname = "loginphp";

// Conectar
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Receber dados
$nome = $_POST['nome'];
$categoria = $_POST['categoria'];
$quantidade = $_POST['quantidade']
$valor = $_POST['valor']

// Inserir no banco
$sql = "INSERT INTO produtos (nome, categoria, quantidade, valor) VALUES ('$nome', '$categoria', '$quantidade', '$valor')";

if ($conn->query($sql) === TRUE) {
    echo "produto cadastrado com sucesso!";
    echo "<br><a href='login.php'>Ir para login</a>";
} else {
    echo "Erro: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>