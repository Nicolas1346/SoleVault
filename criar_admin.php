<?php
require_once 'conexao.php';
require_once 'protecao.php';

$erro = '';
$sucesso = '';
$consulta = $pdo->query("SELECT COUNT(*) FROM usuarios WHERE perfil = 'admin'");
$jaExisteAdmin = (int)$consulta->fetchColumn() > 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$jaExisteAdmin) {
    if (!validar_token_csrf()) {
        $erro = 'Solicitação inválida. Atualize a página e tente novamente.';
    } else {
        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 10) {
            $erro = 'Preencha o nome, informe um e-mail válido e use uma senha com pelo menos 10 caracteres.';
        } else {
            try {
                $hash = password_hash($senha, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare(
                    "INSERT INTO usuarios (nome, email, senha_hash, perfil) VALUES (:nome, :email, :senha_hash, 'admin')"
                );
                $stmt->execute([
                    'nome' => $nome,
                    'email' => $email,
                    'senha_hash' => $hash
                ]);
                $sucesso = 'Administrador criado! Apague agora o arquivo criar_admin.php e entre em login.php.';
                $jaExisteAdmin = true;
            } catch (PDOException $e) {
                $erro = 'Não foi possível criar o administrador. Verifique se o e-mail já está cadastrado.';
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
</head>
<body>
<header class="topo"><a class="logo" href="index.php">SoleVault</a></header>
<main class="container estreito">
    <section class="painel">
        <h1>Criar primeiro administrador</h1>
        <?php if ($erro): ?><p class="mensagem erro"><?= escapar($erro) ?></p><?php endif; ?>
        <?php if ($sucesso): ?><p class="mensagem sucesso"><?= escapar($sucesso) ?></p><?php endif; ?>

        <?php if ($jaExisteAdmin): ?>
            <p>Já existe um administrador cadastrado. Por segurança, este cadastro está bloqueado.</p>
            <p><a class="botao" href="login.php">Ir para o login</a></p>
        <?php else: ?>
            <p>Use esta página somente para criar o primeiro administrador.</p>
            <form method="POST" class="formulario">
                <input type="hidden" name="csrf_token" value="<?= escapar(gerar_token_csrf()) ?>">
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
