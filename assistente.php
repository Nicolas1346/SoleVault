<?php
require_once 'protecao.php';
$csrfToken = gerar_token_csrf();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assistente IA | SoleVault</title>
    <link rel="stylesheet" href="css/site.css">
    <link rel="stylesheet" href="css/assistente.css">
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

    <main class="assistente-container">
        <section class="assistente-painel">
            <div class="assistente-cabecalho">
                <p class="subtitulo">SOLEVAULT • INTELIGÊNCIA ARTIFICIAL</p>
                <h1>Assistente Streetwear</h1>
                <p>Pergunte sobre estilo, combinações ou produtos do nosso catálogo.</p>
            </div>

            <div id="chat-mensagens" class="chat-mensagens" aria-live="polite">
                <div class="mensagem mensagem-assistente">
                    Olá! Sou o assistente do SoleVault. Como posso ajudar você hoje?
                </div>
            </div>

            <form id="chat-form" class="chat-form">
                <label class="sr-only" for="chat-texto">Digite sua mensagem</label>
                <textarea id="chat-texto" maxlength="1200" rows="2" placeholder="Ex.: Quais tênis temos no catálogo?" required></textarea>
                <button id="chat-enviar" type="submit">Enviar</button>
            </form>
            <p class="assistente-aviso">As respostas são geradas por IA. Confira os detalhes do produto no catálogo.</p>
        </section>
    </main>

    <script>
        window.SOLEVAULT_CHAT = {
            endpoint: 'api/assistente.php',
            csrfToken: <?= json_encode($csrfToken) ?>
        };
    </script>
    <script src="js/assistente.js"></script>
</body>
</html>
