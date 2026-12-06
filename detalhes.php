<?php

require_once 'conexao.php';
require_once 'protecao.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: catalogo.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = :id");
$stmt->execute(['id' => $id]);

$produto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produto) {
    http_response_code(404);
    die('Produto não encontrado.');
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escapar($produto['nome']) ?> | SoleVault</title>
    <link rel="stylesheet" href="css/site.css">
    <link rel="manifest" href="/manifest.json">
</head>

<body>

<header class="topo">
    <a class="logo" href="index.php">SoleVault</a>

    <nav>
        <a href="index.php">Início</a>
        <a href="catalogo.php">Catálogo</a>
    </nav>
</header>

<main class="container">

    <section class="painel">

        <img
            src="<?= escapar($produto['imagem']) ?>"
            alt="<?= escapar($produto['nome']) ?>"
            style="max-width: 100%; max-height: 450px; object-fit: contain;"
        >

        <h1><?= escapar($produto['nome']) ?></h1>

        <p>Marca: <?= escapar($produto['marca']) ?></p>

        <p>Categoria: <?= escapar($produto['categoria']) ?></p>

        <h2>
            R$ <?= number_format((float)$produto['preco'], 2, ',', '.') ?>
        </h2>

        <p>Tamanho: <?= escapar($produto['tamanho']) ?></p>

        <p><?= nl2br(escapar($produto['descricao'])) ?></p>

        <a class="botao" href="catalogo.php">Voltar ao catálogo</a>

    </section>

</main>

</body>
</html>
