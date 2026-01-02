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

// Carregar o arquivo de conexão com o banco de dados
require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php';  // Certifique-se de que o caminho está correto

// Verificar se o ID da turma e o ID do curso foram passados
$idTurma = isset($_GET['idTurma']) ? (int)$_GET['idTurma'] : 0;
$idCurso = isset($_GET['idCurso']) ? (int)$_GET['idCurso'] : 0;

if ($idTurma > 0) {
    // Verificar se existe dependência na tabela tbChamada com base no IdTurma
    $sqlChamada = "SELECT COUNT(*) FROM tbChamada WHERE IdTurma = :idTurma";
    $stmtChamada = $pdo->prepare($sqlChamada);
    $stmtChamada->bindParam(':idTurma', $idTurma, PDO::PARAM_INT);
    $stmtChamada->execute();
    $chamadaCount = $stmtChamada->fetchColumn();

    if ($chamadaCount > 0) {
        echo json_encode(['status' => 'erro', 'tabela' => 'tbChamada', 'mensagem' => 'Existem registros na tabela tbChamada que impedem a exclusão da turma.']);
        exit;
    }
}

if ($idCurso > 0) {
    // Verificar se existe dependência na tabela que vincula IdCurso (por exemplo, tbMatricula ou outra tabela)
    $sqlCurso = "SELECT COUNT(*) FROM tbMatricula WHERE IdCurso = :idCurso"; // Troque 'tbMatricula' se necessário
    $stmtCurso = $pdo->prepare($sqlCurso);
    $stmtCurso->bindParam(':idCurso', $idCurso, PDO::PARAM_INT);
    $stmtCurso->execute();
    $cursoCount = $stmtCurso->fetchColumn();

    if ($cursoCount > 0) {
        echo json_encode(['status' => 'erro', 'tabela' => 'tbMatricula', 'mensagem' => 'Existem registros na tabela tbMatricula que impedem a exclusão do curso.']);
        exit;
    }
}

// Se não houver dependência, permite exclusão
echo json_encode(['status' => 'sucesso', 'mensagem' => 'A exclusão da turma e do curso pode ser realizada sem problemas.']);
?>
