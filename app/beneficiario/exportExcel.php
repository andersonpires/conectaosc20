<?php
session_set_cookie_params(['httponly' => true]);
ini_set('session.gc_maxlifetime', 86400); // 24 horas
session_start();
session_regenerate_id(true);
date_default_timezone_set('America/Sao_Paulo');

// Verifica se as variáveis de sessão BASE_PATH e BASE_URL estão definidas
if (!isset($_SESSION['BASE_PATH']) || !isset($_SESSION['BASE_URL'])) {
    // Salva a URL atual para redirecionar o usuário após o login
    $redirect_url = urlencode($_SERVER['REQUEST_URI']); // Codifica o endereço atual
    header("Location:" . dirname($_SERVER['SERVER_NAME']) . "/../../login.php?redirect=$redirect_url"); // Redireciona para o login com o endereço de volta via GET
    exit(); // Garante que o código abaixo não será executado
}
require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php';


header('Content-Type: application/json');

$sql = "SELECT 
            a.IdUsuario,
            a.Nome,
            (SELECT GROUP_CONCAT(c.NomeTurma SEPARATOR '/ ')
             FROM tbMatricula m 
             JOIN tbTurma c ON m.IdTurma = c.IdTurma 
             WHERE m.IdUsuario = a.IdUsuario) AS Turmas,
            a.Nascimento,
            a.CPF,
            a.Endereco,
            a.Bairro,
            a.Cidade,
            a.Telefone,
            a.WhatsApp,
            a.NomeResp1,
            a.WhatsAppResp1,
            a.Obs
        FROM tbAluno a
        WHERE a.Habilitado = 1
        ORDER BY a.Nome ASC";

$stmt = $pdo->query($sql);
$dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($dados);
