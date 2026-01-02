<?php
$servername1 = "localhost";
$username1 = "root";
$password1 = "F@ce1991!";
$dbname1 = "mwtech63_matricula";
$port1 = 3306;

try {
    // Define o DSN (Data Source Name)
    $dsn = "mysql:host={$servername1};port={$port1};dbname={$dbname1};charset=utf8";
    
    // Cria a instância PDO com as opções desejadas
    $pdo = new PDO($dsn, $username1, $password1, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Erros como exceções
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetch padrão como array associativo
        // PDO::ATTR_PERSISTENT      => true,                   // Opcional: conexão persistente
    ]);
} catch (PDOException $e) {
    die("Conexão falhou: " . $e->getMessage());
}
?>
