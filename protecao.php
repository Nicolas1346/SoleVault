<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function escapar($valor) {
    return htmlspecialchars(
        (string)($valor ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

function gerar_token_csrf() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function validar_token_csrf() {
    $token = $_POST['csrf_token'] ?? '';

    return isset($_SESSION['csrf_token'])
        && is_string($token)
        && hash_equals($_SESSION['csrf_token'], $token);
}

function exigir_admin() {
    if (
        empty($_SESSION['usuario_id']) ||
        ($_SESSION['usuario_perfil'] ?? '') !== 'admin'
    ) {
        header('Location: login.php');
        exit;
    }
}
