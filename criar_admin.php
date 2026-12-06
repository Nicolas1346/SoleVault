<?php

require_once 'conexao.php';
require_once 'protecao.php';

$erro = '';
$sucesso = '';

$consulta = $pdo->query(
    "SELECT COUNT(*) FROM usuarios WHERE perfil = 'admin'"
);

$jaExisteAdmin = (int)$consulta->fetchColumn() > 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$jaExisteAdmin) {

    if (!validar_token_csrf()) {

        $erro = 'Solicitação inválida. Atualize a página.';

    } else {

        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        if (
            mb_strlen($nome) < 3 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($senha) < 10
        ) {

            $erro = 'Confira os dados e utilize uma senha com pelo menos 10 caracteres.';

        } else {

            try {

                $hash = password_hash($senha, PASSWORD_DEFAULT);

                $stmt = $pdo->prepare(
                    "INSERT INTO usuarios
                    (nome, email, senha_hash, perfil)
                    VALUES
                    (:nome, :email, :senha_hash, 'admin')"
                );

                $stmt->execute([
                    'nome' => $nome,
                    'email' => $email,
                    'senha_hash' => $hash
                ]);

                $sucesso = 'Administrador criado! Apague este arquivo e entre pelo login.';

                $jaExisteAdmin = true;

            } catch (PDOException $e) {

                error_log($e->getMessage());

                $erro = 'Não foi possível criar o administrador. Verifique o e-mail.';
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar administrador | SoleVault</title>
    <link rel="stylesheet" href="css/site.css">
    <link rel="manifest" href="/manifest.json">
</head>

<body>

<header class="topo">
    <a class="logo" href="index.php">SoleVault</a>
</header>

<main class="container estreito">

    <section class="painel">

        <h1>Criar primeiro administrador</h1>

        <?php if ($erro): ?>
            <p class="mensagem erro"><?= escapar($erro) ?></p>
        <?php endif; ?>

        <?php if ($sucesso): ?>
            <p class="mensagem sucesso"><?= escapar($sucesso) ?></p>
        <?php endif; ?>

        <?php if ($jaExisteAdmin): ?>

            <p>Já existe um administrador cadastrado.</p>
            <a class="botao" href="login.php">Ir para o login</a>

        <?php else: ?>

            <form method="POST" class="formulario">

                <input type="hidden" name="csrf_token"
                       value="<?= escapar(gerar_token_csrf()) ?>">

                <label>Nome
                    <input type="text" name="nome" required maxlength="150">
                </label>

                <label>E-mail
                    <input type="email" name="email" required maxlength="150">
                </label>

                <label>Senha (mínimo 10 caracteres)
                    <input type="password" name="senha" required minlength="10">
                </label>

                <button type="submit">Criar administrador</button>

            </form>

        <?php endif; ?>

    </section>

</main>

</body>
</html>
