
<?php
$servidor = getenv("MYSQLHOST");
$banco    = getenv("MYSQLDATABASE");
$usuario  = getenv("MYSQLUSER");
$senha    = getenv("MYSQLPASSWORD");
$porta    = getenv("MYSQLPORT");

try {
    $pdo = new PDO(
        "mysql:host=$servidor;port=3006;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    error_log($e->getMessage());
    die("Erro ao conectar ao banco de dados.");
}
?>
