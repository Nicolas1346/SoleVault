<?php
require_once 'conexao.php';
$produtos = $pdo->query("SELECT id, nome, marca, preco, imagem FROM produtos ORDER BY criado_em DESC LIMIT 4")->fetchAll(PDO::FETCH_ASSOC);

function escapar_inicio($valor)
{
    return htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoleVault | Streetwear e Sneakers</title>
    <link rel="stylesheet" href="css/site.css">
    <link rel="manifest" href="/manifest.json">
</head>

<body>
    <header class="topo">
        <a class="logo" href="index.php">SoleVault</a>
        <nav>
            <a href="index.php">Início</a>
            <a href="catalogo.php">Catálogo</a>
            <a href="assistente.php">Assistente IA</a>
            <a href="criar_admin.php">Administrador</a>
        </nav>
    </header>

    <main>
        <section class="hero">
            <div class="hero-conteudo">
                <p class="subtitulo">SOLEVAULT • STREETWEAR</p>
                <h1>Seu estilo.<br>Seu próximo passo.</h1>
                <p>Explore nossa seleção de sneakers e peças streetwear.</p>
                <a class="botao" href="catalogo.php">Explorar catálogo</a>
            </div>
        </section>

        <section class="container secao-destaques">
            <div class="cabecalho-pagina">
                <div>
                    <p class="subtitulo">SELEÇÃO SOLEVAULT</p>
                    <h2>Produtos em destaque</h2>
                </div>
                <a href="catalogo.php">Ver catálogo completo →</a>
            </div>

            <?php if ($produtos): ?>
                <div class="grade-produtos">
                    <?php foreach ($produtos as $produto): ?>
                        <article class="card-produto">
                            <a href="detalhes.php?id=<?= (int)$produto['id'] ?>">
                                <img src="<?= escapar_inicio($produto['imagem']) ?>" alt="<?= escapar_inicio($produto['nome']) ?>">
                                <p class="marca"><?= escapar_inicio($produto['marca']) ?></p>
                                <h3><?= escapar_inicio($produto['nome']) ?></h3>
                                <p class="preco">R$ <?= number_format((float)$produto['preco'], 2, ',', '.') ?></p>
                            </a>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>Em breve, novos produtos por aqui.</p>
            <?php endif; ?>

        </section>
    </main>

    <footer class="rodape">
        <p>© <?= date('Y') ?> SoleVault. Todos os direitos reservados.</p>
    </footer>
</body>

</html>
