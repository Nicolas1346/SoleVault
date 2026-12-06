<?php
require_once 'conexao.php';
require_once 'protecao.php';
exigir_admin();

$erro = '';
$sucesso = '';
$produtoEdicao = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validar_token_csrf()) {
        $erro = 'Solicitação inválida. Atualize a página e tente novamente.';
    } else {
        $acao = $_POST['acao'] ?? '';

        if ($acao === 'salvar') {
            $id = (int)($_POST['id'] ?? 0);
            $nome = trim($_POST['nome'] ?? '');
            $marca = trim($_POST['marca'] ?? '');
            $categoria = trim($_POST['categoria'] ?? '');
            $preco = str_replace(',', '.', trim($_POST['preco'] ?? ''));
            $tamanho = trim($_POST['tamanho'] ?? '');
            $descricao = trim($_POST['descricao'] ?? '');
            $imagem = trim($_POST['imagem'] ?? '');

            if ($nome === '' || $marca === '' || !in_array($categoria, ['tenis', 'roupas', 'acessorios'], true)
                || !is_numeric($preco) || (float)$preco < 0 || $tamanho === '' || $imagem === '') {
                $erro = 'Preencha os campos obrigatórios corretamente.';
            } elseif (strlen($imagem) > 500) {
                $erro = 'O endereço da imagem deve ter no máximo 500 caracteres.';
            } else {
                if ($id > 0) {
                    $stmt = $pdo->prepare(
                        "UPDATE produtos SET marca=:marca, nome=:nome, categoria=:categoria, preco=:preco,
                         tamanho=:tamanho, descricao=:descricao, imagem=:imagem WHERE id=:id"
                    );
                    $stmt->execute([
                        'marca' => $marca, 'nome' => $nome, 'categoria' => $categoria,
                        'preco' => $preco, 'tamanho' => $tamanho,
                        'descricao' => $descricao !== '' ? $descricao : null,
                        'imagem' => $imagem, 'id' => $id
                    ]);
                    $sucesso = 'Produto atualizado.';
                } else {
                    $stmt = $pdo->prepare(
                        "INSERT INTO produtos (marca, nome, categoria, preco, tamanho, descricao, imagem)
                         VALUES (:marca, :nome, :categoria, :preco, :tamanho, :descricao, :imagem)"
                    );
                    $stmt->execute([
                        'marca' => $marca, 'nome' => $nome, 'categoria' => $categoria,
                        'preco' => $preco, 'tamanho' => $tamanho,
                        'descricao' => $descricao !== '' ? $descricao : null,
                        'imagem' => $imagem
                    ]);
                    $sucesso = 'Produto cadastrado.';
                }
            }
        } elseif ($acao === 'excluir') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = :id");
                $stmt->execute(['id' => $id]);
                $sucesso = 'Produto excluído.';
            }
        }
    }
}

if (isset($_GET['editar'])) {
    $stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = :id");
    $stmt->execute(['id' => (int)$_GET['editar']]);
    $produtoEdicao = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

$produtos = $pdo->query("SELECT * FROM produtos ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$token = gerar_token_csrf();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel administrativo | SoleVault</title>
    <link rel="stylesheet" href="css/site.css">
    <link rel="stylesheet" href="css/admin.css">
    <link rel="manifest" href="/manifest.json">
</head>
<body>
<header class="topo">
    <a class="logo" href="index.php">SoleVault</a>
    <nav><a href="index.php">Início</a><a href="catalogo.php">Catálogo</a><a href="logout.php">Sair</a></nav>
</header>
<main class="container">
    <div class="cabecalho-pagina">
        <div><p class="subtitulo">Área restrita</p><h1>Painel administrativo</h1>
        <p>Olá, <?= escapar($_SESSION['usuario_nome'] ?? 'Administrador') ?>.</p></div>
    </div>

    <?php if ($erro): ?><p class="mensagem erro"><?= escapar($erro) ?></p><?php endif; ?>
    <?php if ($sucesso): ?><p class="mensagem sucesso"><?= escapar($sucesso) ?></p><?php endif; ?>

    <section class="painel">
        <h2><?= $produtoEdicao ? 'Editar produto' : 'Cadastrar produto' ?></h2>
        <form method="POST" class="formulario grade-form">
            <input type="hidden" name="csrf_token" value="<?= escapar($token) ?>">
            <input type="hidden" name="acao" value="salvar">
            <input type="hidden" name="id" value="<?= escapar($produtoEdicao['id'] ?? '') ?>">

            <label>Nome do produto
                <input type="text" name="nome" required maxlength="150" value="<?= escapar($produtoEdicao['nome'] ?? '') ?>">
            </label>
            <label>Marca
                <input type="text" name="marca" required maxlength="100" value="<?= escapar($produtoEdicao['marca'] ?? '') ?>">
            </label>
            <label>Categoria
                <select name="categoria" required>
                    <option value="">Selecione</option>
                    <option value="tenis" <?= (($produtoEdicao['categoria'] ?? '') === 'tenis') ? 'selected' : '' ?>>Tênis</option>
                    <option value="roupas" <?= (($produtoEdicao['categoria'] ?? '') === 'roupas') ? 'selected' : '' ?>>Roupas</option>
                     <option value="acessorios" <?= (($produtoEdicao['categoria'] ?? '') === 'acessorios') ? 'selected' : '' ?>>Acessorios</option>
                </select>
            </label>
            <label>Preço (ex.: 379.90)
                <input type="text" name="preco" required inputmode="decimal" value="<?= escapar($produtoEdicao['preco'] ?? '') ?>">
            </label>
            <label>Tamanho
                <input type="text" name="tamanho" required maxlength="20" value="<?= escapar($produtoEdicao['tamanho'] ?? '') ?>">
            </label>
            <label>URL da imagem
                <input type="url" name="imagem" required maxlength="500" value="<?= escapar($produtoEdicao['imagem'] ?? '') ?>">
            </label>
            <label class="campo-largo">Descrição
                <textarea name="descricao" rows="4"><?= escapar($produtoEdicao['descricao'] ?? '') ?></textarea>
            </label>
            <div class="acoes-form campo-largo">
                <button type="submit"><?= $produtoEdicao ? 'Salvar alterações' : 'Cadastrar produto' ?></button>
                <?php if ($produtoEdicao): ?><a class="botao secundario" href="admin.php">Cancelar edição</a><?php endif; ?>
            </div>
        </form>
    </section>

    <section class="painel">
        <h2>Produtos cadastrados (<?= count($produtos) ?>)</h2>
        <?php if (!$produtos): ?>
            <p>Nenhum produto cadastrado ainda.</p>
        <?php else: ?>
            <div class="tabela-responsiva">
                <table>
                    <thead><tr><th>Produto</th><th>Marca</th><th>Categoria</th><th>Preço</th><th>Ações</th></tr></thead>
                    <tbody>
                    <?php foreach ($produtos as $produto): ?>
                        <tr>
                            <td><?= escapar($produto['nome']) ?></td>
                            <td><?= escapar($produto['marca']) ?></td>
                            <td><?= escapar($produto['categoria']) ?></td>
                            <td>R$ <?= number_format((float)$produto['preco'], 2, ',', '.') ?></td>
                            <td class="acoes-tabela">
                                <a class="botao pequeno secundario" href="admin.php?editar=<?= (int)$produto['id'] ?>">Editar</a>
                                <form method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este produto?');">
                                    <input type="hidden" name="csrf_token" value="<?= escapar($token) ?>">
                                    <input type="hidden" name="acao" value="excluir">
                                    <input type="hidden" name="id" value="<?= (int)$produto['id'] ?>">
                                    <button class="perigo pequeno" type="submit">Excluir</button>
                                </form>
                                <a class="botao pequeno" href="detalhes.php?id=<?= (int)$produto['id'] ?>">Ver</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
