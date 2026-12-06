<?php

require_once 'conexao.php';
require_once 'protecao.php';

$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (!validar_token_csrf()) {
        $erros[] = 'Solicitação inválida. Atualize a página.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'E-mail inválido.';
    } elseif ($senha === '') {
        $erros[] = 'Digite sua senha.';
    } else {

        $sql = "SELECT id, nome, email, senha_hash, perfil
                FROM usuarios
                WHERE email = :email";

        $stmt = $pdo->prepare($sql);
        $stmt->execute(['email' => $email]);

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($senha, $usuario['senha_hash'])) {

            session_regenerate_id(true);

            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_email'] = $usuario['email'];
            $_SESSION['usuario_perfil'] = $usuario['perfil'];

            unset($_SESSION['csrf_token']);

            if ($usuario['perfil'] === 'admin') {
                header('Location: admin.php');
            } else {
                header('Location: index.php');
            }

            exit;

        } else {
            $erros[] = 'E-mail ou senha incorretos.';
        }
    }
}

$token = gerar_token_csrf();

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoleVault | Login</title>
    <link rel="stylesheet" href="css/login.css">
    <link rel="manifest" href="/manifest.json">
</head>
<body>

<div class="container">
    <main>
        <?php foreach ($erros as $erro): ?>
            <p class="erro"><?= escapar($erro) ?></p>
        <?php endforeach; ?>

        <h1>Bem-vindo de volta!</h1>
        
        <p>Entre na sua conta e continue explorando o melhor
        <br> do <span class="destaque">streetwear.</span></p>
        

        <form action="login.php" method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?= escapar($token) ?>">

            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email"
                   placeholder="Digite seu e-mail" required>

            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha"
                   placeholder="Digite sua senha" required>

            <button type="submit">Entrar</button>

        </form>

        <p>Não tem uma conta?
            <a href="cadastro.php">Cadastre-se</a>
        </p>

    </main> 

    <aside>
    </aside>
</div>

</body>
</html>
