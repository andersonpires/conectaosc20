<?php
header('Content-Type: application/json');
session_set_cookie_params(['httponly' => true]);
session_start();
session_regenerate_id(true);
date_default_timezone_set('America/Sao_Paulo');
if (!isset($_SESSION['BASE_URL']) && !isset($_SESSION['BASE_PATH'])) {
    header("Location: " . __DIR__ . "/../login.php");
    exit();
}
require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['curso'], $_POST['turma'])) {
    $curso = $_POST['curso'];
    $turma = $_POST['turma'];

    $sql = "SELECT a.Nome, a.Nascimento, a.Endereco, a.Bairro, a.Cidade, a.UF, 
               cu.NomeCurso, t.NomeTurma, a.Habilitado
        FROM tbMatricula m
        INNER JOIN tbAluno a ON m.IdUsuario = a.IdUsuario
        INNER JOIN tbCurso cu ON m.IdCurso = cu.IdCurso
        INNER JOIN tbTurma t ON m.IdTurma = t.IdTurma
        WHERE m.IdCurso = ? AND m.Habilitado = 1";

    // Adiciona a condição de IdTurma apenas se não for "todas"
    if ($turma !== "todas") {
        $sql .= " AND m.IdTurma = ?";
    }

    $sql .= " ORDER BY a.Nome";

    // Prepara a query
    $stmt = $pdo->prepare($sql);

    // Executa a query de forma condicional
    if ($turma !== "todas") {
        $stmt->execute([$curso, $turma]);
    } else {
        $stmt->execute([$curso]);
    }

    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);


    echo json_encode($data);
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Parâmetros inválidos']);
}
