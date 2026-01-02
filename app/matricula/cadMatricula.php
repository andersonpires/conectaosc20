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
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php';

// Receber os dados do formulário
$qntBenef = $_POST['qntBenef'];
$beneficiarios = $_POST['codAluno'];
$CursoTurmas = $_POST['CursoTurma'];
$dataMatricula = $_POST['dataMatricula'];
$dataConvertida = date('d/m/Y', strtotime($dataMatricula));

// Preparar a query utilizando PDO
$sql = "INSERT INTO tbMatricula (IdCurso, IdTurma, IdUsuario, vData, Habilitado) 
        VALUES (?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE 
            IdCurso = VALUES(IdCurso)";
$stmt = $pdo->prepare($sql);

// Itera sobre os beneficiários e sobre cada curso/turma
foreach ($beneficiarios as $idUsuario) {
    foreach ($CursoTurmas as $CursoTurma) {
        $IdCurso = $CursoTurma['IdCurso'];
        $IdTurma = $CursoTurma['IdTurma'];
        $stmt->execute([$IdCurso, $IdTurma, $idUsuario, $dataConvertida, 1]);
    }
}

// Verifica se alguma linha foi afetada
if ($stmt->rowCount() > 0) {
    $resultado = "Matrícula(s) cadastradas com sucesso";
    $pdo = null;
    header("Location: " . $_SESSION['BASE_URL'] . "/app/beneficiario/listagemSBenef.php?msg=" . urlencode($resultado) . "&matricula=1");
    exit();
} else {
    $resultado = "Erro%20ao%cadastrar%20matrícula(s).";
    echo "<script>alert('Erro ao cadastrar registro.');</script>";
    $pdo = null;
    header("Location: " . $_SESSION['BASE_URL'] . "/app/beneficiario/listagemSBenef.php?erro=" . urlencode($resultado));
    exit();
}
?>
