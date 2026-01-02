<?php
session_set_cookie_params(['httponly' => true]);
session_start();
session_regenerate_id(true);
date_default_timezone_set('America/Sao_Paulo');

if (!isset($_SESSION['BASE_URL']) && !isset($_SESSION['BASE_PATH'])) {
    header("Location: " . __DIR__ . "/../login.php");
    exit();
}

require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['curso2'], $_POST['turma2'], $_POST['dataInicio'], $_POST['dataFim'])) {
    $curso = $_POST['curso2'];
    $turma = $_POST['turma2'];
    $dataInicio = $_POST['dataInicio']; // Data de início
    $dataFim = $_POST['dataFim']; // Data de fim
    $habilitado = $_POST['habilitado2'] ?? 0;
    $turmaInterval = $_POST['turmaInterval'] ?? 0;

    // Converte as datas para o formato adequado (ano-mês-dia)
    $dataInicio = date('Y-m-d', strtotime($dataInicio));
    $dataFim = date('Y-m-d', strtotime($dataFim));

    $sql = "SELECT a.IdUsuario AS IdAluno, a.Nome AS Aluno, c.Dia, c.Mes, c.Ano, c.Data, c.presenca, c.falta, c.faltajust, 
                   cu.NomeCurso, t.NomeTurma, a.Habilitado, m.Habilitado
            FROM tbChamada c
            INNER JOIN tbAluno a ON c.IdAluno = a.IdUsuario
            INNER JOIN tbCurso cu ON c.IdCurso = cu.IdCurso
            INNER JOIN tbTurma t ON c.IdTurma = t.IdTurma
            INNER JOIN tbMatricula m ON c.IdMatricula = m.IdMatricula";

    // Construção condicional da parte do WHERE
    $sql .= " WHERE c.IdCurso = ? AND c.Data >= ? AND c.Data <= ? 
              AND (c.presenca = 1 OR c.falta = 1 OR c.faltajust = 1)";

    // Garante que a filtragem seja por pessoas ativas no cadastro e habilitadas na matrícula
    if ($habilitado == 1) {
        $sql .= " AND a.Habilitado = 1 AND m.Habilitado = 1";
    }

    // Adiciona a condição de IdTurma caso o valor não seja "todas"
    if ($turma !== "todas") {
        $sql .= " AND c.IdTurma = ?";
    }

    $sql .= " ORDER BY a.Nome, c.Data";

    $stmt = $pdo->prepare($sql);

    if ($turma !== "todas") {
        $stmt->execute([$curso, $dataInicio, $dataFim, $turma]);
    } else {
        $stmt->execute([$curso, $dataInicio, $dataFim]);
    }

    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    header('Content-Type: application/json');
    echo json_encode($data);
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Parâmetros inválidos']);
}
