<?php
session_set_cookie_params(['httponly' => true]);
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
require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php'; // Conexão PDO
header('Content-Type: text/html; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['IdCurso']) && !empty($_POST['IdCurso'])) {
    $IdCurso = intval($_POST['IdCurso']); // Sanitizar entrada.

    $stmt = $pdo->prepare("SELECT IdTurma, NomeTurma FROM tbTurma WHERE IdCurso = ?");
    
    if ($stmt->execute([$IdCurso])) {
        echo '<option value="">Selecione a turma</option>';
        if (isset($_POST['todasTurmas']) && $_POST['todasTurmas']==0) {
        }else{
            echo '<option value="todas">TODAS as turmas</option>';
        }
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo '<option value="' . htmlspecialchars($row['IdTurma']) . '">' . htmlspecialchars($row['NomeTurma']) . '</option>';
        }
    } else {
        $errorInfo = $stmt->errorInfo();
        error_log("Erro na consulta: " . $errorInfo[2]);
        echo '<option value="">Erro ao buscar turmas</option>';
    }
} else {
    http_response_code(400); // Bad Request
    echo '<option value="">Curso inválido</option>';
}
