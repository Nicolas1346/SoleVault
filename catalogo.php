<?php

require_once 'conexao.php';
require_once 'protecao.php';

$pesquisa = trim($_GET['buscar'] ?? '');
$categoria = $_GET['categoria'] ?? '';
$tamanho = $_GET['tamanho'] ?? '';
$marcas = $_GET['marcas'] ?? '';

$sql = "SELECT * FROM produtos
        WHERE (nome LIKE :pesquisa_nome OR marca LIKE :pesquisa_marca)
        AND (:categoria = '' OR categoria = :categoria)
        AND (:tamanho = '' OR tamanho = :tamanho)
        AND (:marcas = '' OR marca = :marcas)";

$consulta = $pdo->prepare($sql);

$consulta->execute([
    'pesquisa_nome' => "%$pesquisa%",
    'pesquisa_marca' => "%$pesquisa%",
    'categoria' => $categoria,
    'tamanho' => $tamanho,
    'marcas' => $marcas
]);

$produtos = $consulta->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo | SoleVault</title>
    <link rel="stylesheet" href="css/catalogo.css">
    <link rel="stylesheet" href="css/site.css">
</head>

<body>

   <header class="topo">
        <a class="logo" href="index.php">SoleVault</a>
        <nav>
            <a href="index.php">Início</a>
            <a href="criar_admin.php">Administrador</a>
        </nav>
    </header>



<header>
    <h1>Catálogo de Produtos</h1>
</header>



<main>

    <form method="GET">

        <input
            type="text"
            name="buscar"
            placeholder="Buscar por nome ou marca..."
            value="<?= escapar($pesquisa) ?>"
        >

        <button type="submit">Pesquisar</button>

        <label for="categoria">Categoria:</label>

        <select id="categoria" name="categoria">
            <option value="">Todos</option>
            <option value="tenis" <?= $categoria === 'tenis' ? 'selected' : '' ?>>Tênis</option>
            <option value="roupas" <?= $categoria === 'roupas' ? 'selected' : '' ?>>Roupas</option>
            <option value="acessorios" <?= $categoria === 'acessorios' ? 'selected' : '' ?>>Acessorios</option>
        </select>

        <label for="tamanho">Tamanho:</label>

        <select id="tamanho" name="tamanho">
            <option value="">Todos</option>
            <option value="36/39" <?= $tamanho === '36/39' ? 'selected' : '' ?>>36/39</option>
            <option value="32/35" <?= $tamanho === '32/35' ? 'selected' : '' ?>>32/35</option>
            <option value="M" <?= $tamanho === 'M' ? 'selected' : '' ?>>M</option>
        </select>

        <label for="marcas">Marcas:</label>

        <select id="marcas" name="marcas">
            <option value="">Todos</option>
            <option value="Blacknine" <?= $marcas === 'Blacknine' ? 'selected' : '' ?>>Blacknine</option>
            <option value="Hocks" <?= $marcas === 'Hocks' ? 'selected' : '' ?>>Hocks</option>
        </select>

    </form>

    <section>

        <h2>Produtos disponíveis</h2>

        <?php if ($produtos): ?>

            <?php foreach ($produtos as $produto): ?>

                <article class="produto">

                    <h3><?= escapar($produto['nome']) ?></h3>

                    <img
                        src="<?= escapar($produto['imagem']) ?>"
                        alt="<?= escapar($produto['nome']) ?>"
                    >

                    <p>Marca: <?= escapar($produto['marca']) ?></p>

                    <p>
                        Preço:
                        R$ <?= number_format((float)$produto['preco'], 2, ',', '.') ?>
                    </p>

                    <p>Tamanho: <?= escapar($produto['tamanho']) ?></p>

                    <a href="detalhes.php?id=<?= (int)$produto['id'] ?>">
                        Ver detalhes
                    </a>

                </article>

            <?php endforeach; ?>

        <?php else: ?>

            <p>Nenhum produto encontrado.</p>

        <?php endif; ?>

    </section>

</main>

</body>
</html>
