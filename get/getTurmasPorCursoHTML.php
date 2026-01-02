<?php
// getTurmasPorCursoHTML.php
session_set_cookie_params(['httponly' => true]);
session_start();
session_regenerate_id(true);

date_default_timezone_set('America/Sao_Paulo');
require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php';

$idCurso = $_POST['IdCurso'] ?? '';

if (empty($idCurso)) {
    echo '';
    exit;
}

$stmt = $pdo->prepare("SELECT IdTurma, NomeTurma FROM tbTurma WHERE IdCurso = ? ORDER BY NomeTurma");
$stmt->execute([$idCurso]);
$turmas = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($turmas as $turma) {
    echo "<option value='{$turma['IdTurma']}'>{$turma['NomeTurma']}</option>";
} ?>
