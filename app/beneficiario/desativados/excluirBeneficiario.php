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
    header("Location:" . dirname($_SERVER['SERVER_NAME']) . "/../../login.php?erro=Ocorreu%20um%20erro!%20Talvez%20você%20tenha%20perdido%20sua%20última%20ação.%20Verifique."); // Redireciona para o login com o endereço de volta via GET
    exit(); // Garante que o código abaixo não será executado
}
require_once $_SESSION['BASE_PATH'] . '/checa-token.php';
require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php';

$IdUsuario = $_POST['IdUsuario'];

// Captura do colaborador logado e horário
$IdColaboradorAlt = $_SESSION['Cod'] ?? null;
$TimeAlterado = date('d-m-Y H:i:s');

// Atualiza também quem excluiu e quando
$sql = "UPDATE `tbAluno` 
        SET `Habilitado` = ?, `IdColaboradorAlt` = ?, `TimeAlterado` = ? 
        WHERE `IdUsuario` = ?";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(1, $habilitado, PDO::PARAM_INT);
$stmt->bindParam(2, $IdColaboradorAlt, PDO::PARAM_INT);
$stmt->bindParam(3, $TimeAlterado, PDO::PARAM_STR);
$stmt->bindParam(4, $IdUsuario, PDO::PARAM_INT);


// Defina os valores dos parâmetros
$habilitado = 0;
$idUsuario = (int) $IdUsuario; // Converta para inteiro para segurança

// Execute a consulta
$stmt->execute();

// Feche a instrução
$stmt = null;
$pdo = null;
header('Location: listagemSBenef.php');
?>
