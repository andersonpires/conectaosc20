<?php
session_set_cookie_params(['httponly' => true]);
session_start();
session_regenerate_id(true);
date_default_timezone_set('America/Sao_Paulo');
if (!isset($_SESSION['BASE_URL']) && !isset($_SESSION['BASE_PATH'])) {
    header("Location: " . __DIR__ . "/../login.php");
    exit();
}
require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php'; // Conexão PDO
header('Content-Type: text/html; charset=utf-8');

if (isset($_GET['IdCurso']) && $_GET['IdCurso'] === 'all') {
    // SELECT * FROM tbTurma WHERE Habilitado = 1 ORDER BY NomeTurma
    // E exibe os <option> normalmente
    $stmt = $pdo->prepare("SELECT IdTurma, NomeTurma FROM tbTurma");
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($rows && count($rows) > 0) {
        // Cria as opções do dropdown com os resultados
        $options = '<option value="">Selecione a turma</option>';
        foreach ($rows as $row) {
            $options .= '<option value="' . htmlspecialchars($row['IdTurma'], ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($row['NomeTurma'], ENT_QUOTES, 'UTF-8') . '</option>';
        }
        echo $options;
        exit;
    } else {
        echo '<option value="">Nenhuma turma encontrada</option>';
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['IdCurso']) && !empty($_GET['IdCurso'])) {
    $IdCurso = intval($_GET['IdCurso']); // Sanitiza a entrada

    // Prepara a consulta utilizando parâmetro
    $stmt = $pdo->prepare("SELECT IdTurma, NomeTurma FROM tbTurma WHERE IdCurso = ?");
    $stmt->execute([$IdCurso]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($rows && count($rows) > 0) {
        // Cria as opções do dropdown com os resultados
        $options = '<option value="">Selecione a turma</option>';
        foreach ($rows as $row) {
            $options .= '<option value="' . htmlspecialchars($row['IdTurma'], ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($row['NomeTurma'], ENT_QUOTES, 'UTF-8') . '</option>';
        }
        echo $options;
    } else {
        echo '<option value="">Nenhuma turma encontrada</option>';
    }
} else {
    echo '<option value="">Parâmetro IdCurso inválido</option>';
}
