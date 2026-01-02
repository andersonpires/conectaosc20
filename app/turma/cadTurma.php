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
require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php';


// Atribuindo valores caso existam no $_POST
$NomeTurma = isset($_POST['NomeTurma']) ? $_POST['NomeTurma'] : null;
$IdCurso = isset($_POST['IdCurso']) ? $_POST['IdCurso'] : null;
$Municipio = isset($_POST['Municipio']) ? $_POST['Municipio'] : null;
$Local = isset($_POST['Local']) ? $_POST['Local'] : null;
$Obs = isset($_POST['Obs']) ? $_POST['Obs'] : null;

// Preparando a statement
$sql = "INSERT INTO tbTurma (NomeTurma, IdCurso, Municipio, Local, Obs) VALUES (?, ?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);

// Vinculando os parâmetros à statement
$stmt->bindParam(1, $NomeTurma, PDO::PARAM_STR);
$stmt->bindParam(2, $IdCurso, PDO::PARAM_INT);
$stmt->bindParam(3, $Municipio, PDO::PARAM_STR);
$stmt->bindParam(4, $Local, PDO::PARAM_STR);
$stmt->bindParam(5, $Obs, PDO::PARAM_STR);

// Executando a statement
$stmt->execute();

// Verificando se a query foi executada com sucesso
if ($stmt->rowCount() > 0) {
    $resultado = "Registro%20cadastrado%20com%20sucesso";
    header("Location: formTurma.php?msg=$resultado");
} else {
    $resultado = "Erro%20ao%cadastrar%20doações.";
    header("Location: formTurma.php?erro=$resultado");
}

