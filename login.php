<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- <section>
        <h2>LOGIN</h2>
        <label for="">Email</label>
        <input type="email">
        <br>
        <label for="">Senha</label>
        <input type="text">
    </section> -->
         <main class="client-auth-container"> 

            <header class="client-auth-header">
            <h1 class="client-auth-title">Login</h1>
            <p class="client-auth-subtitle">Controle de estoque</p>
        </header>

            <div class="client-auth-panel">
            <form class="client-auth-form" data-client-login-form>
                <div class="client-form-group">
                    <label class="client-form-label" for="client-email">E-mail</label>
                    <input 
                        type="email" 
                        id="client-email" 
                        name="email" 
                        class="client-form-input" 
                        placeholder="Digite seu e-mail"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="client-form-group">
                    <label class="client-form-label" for="client-password">Senha</label>
                    <div class="client-form-input-wrapper">
                        <input 
                            type="password" 
                            id="client-password" 
                            name="password" 
                            class="client-form-input" 
                            placeholder="Digite sua senha"
                            autocomplete="current-password"
                            required
                        >
                        <button 
                            type="button" 
                            class="client-show-password-btn" 
                            data-show-password
                            aria-label="Mostrar senha"
                        >
                             Mostrar
                        </button>
                    </div>
                </div>

                  <button type="submit" class="client-login-btn">Entrar</button>
                <div data-login-message class="message"></div>
            </form>
        </div>
         </main>
    

</body>
</html>


<?php
session_start();

$servername = "localhost";
$username = "root"; 
$password = ""; // ou sua senha do MySQL
$dbname = "loginphp";

$conn = new mysqli("localhost", "root", "", "loginphp");
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$email = $_POST['email'];
$senhaDigitada = $_POST['senha'];

// Busca o usuário
$sql = "SELECT * FROM usuarios WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $dados = $result->fetch_assoc();

    // verifica senha com hash
    if (password_verify($senhaDigitada, $dados['senha'])) {
        $_SESSION['email'] = $dados['email'];
        header("Location: painel.php");
        exit;
    } else {
        echo "Senha incorreta! <a href='login.php'>Tentar novamente</a>";
    }
} else {
    echo "Usuário não encontrado! <a href='login.php'>Tentar novamente</a>";
}

$stmt->close();
$conn->close();
?>