<?php
$servidor = trim((string)getenv("MYSQLHOST"));
$banco    = trim((string)getenv("MYSQLDATABASE"));
$usuario  = trim((string)getenv("MYSQLUSER"));
$senha    = (string)getenv("MYSQLPASSWORD");
$porta    = trim((string)getenv("MYSQLPORT")) ?: "3306";

try {
    $pdo = new PDO(
        "mysql:host=$servidor;port=$porta;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("ERRO DETALHADO: " . $e->getMessage());
}
