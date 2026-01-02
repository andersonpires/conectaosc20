<?php
// getRelatorioPresencaCursoTurmaJson.php
session_set_cookie_params(['httponly' => true]);
session_start();
session_regenerate_id(true);
date_default_timezone_set('America/Sao_Paulo');

require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php';

header('Content-Type: application/json');

$dataInicio = $_POST['dataInicio'] ?? '';
$dataFim = $_POST['dataFim'] ?? '';
$turbulk = $_POST['turma'] ?? [];
$diasSelecionados = $_POST['dias'] ?? [];

if (empty($dataInicio) || empty($dataFim)) {
    echo json_encode([]);
    exit;
}

$params = [$dataInicio, $dataFim];
$whereTurma = '';
if (!empty($turbulk) && is_array($turbulk)) {
    $placeholdersTurma = implode(',', array_fill(0, count($turbulk), '?'));
    $whereTurma = " AND c.IdTurma IN ($placeholdersTurma)";
    $params = array_merge($params, $turbulk);
}

$stmtDatas = $pdo->prepare("SELECT DISTINCT Data FROM tbChamada WHERE Data BETWEEN ? AND ? ORDER BY Data ASC");
$stmtDatas->execute([$dataInicio, $dataFim]);
$datas = $stmtDatas->fetchAll(PDO::FETCH_COLUMN);

if (!empty($diasSelecionados)) {
    $datas = array_filter($datas, function ($data) use ($diasSelecionados) {
        $map = ['0' => 'DOM', '1' => 'SEG', '2' => 'TER', '3' => 'QUA', '4' => 'QUI', '5' => 'SEX', '6' => 'SAB'];
        $dia = $map[date('w', strtotime($data))] ?? '';
        return in_array($dia, $diasSelecionados);
    });
    $datas = array_values($datas);
}

if (empty($datas)) {
    echo json_encode([]);
    exit;
}

$placeholdersData = implode(',', array_fill(0, count($datas), '?'));
$paramsFinal = array_merge($params, $datas);

$stmt = $pdo->prepare("SELECT c.IdCurso, cr.NomeCurso, c.IdTurma, t.NomeTurma, c.Data, COUNT(*) as TotalPresencas
    FROM tbChamada c
    INNER JOIN tbCurso cr ON cr.IdCurso = c.IdCurso
    INNER JOIN tbTurma t ON t.IdTurma = c.IdTurma
    WHERE c.Data BETWEEN ? AND ? AND c.presenca = 1 $whereTurma AND c.Data IN ($placeholdersData)
    GROUP BY c.IdCurso, cr.NomeCurso, c.IdTurma, t.NomeTurma, c.Data
    ORDER BY cr.NomeCurso, t.NomeTurma, c.Data");
$stmt->execute($paramsFinal);
$resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

$tabela = [];
foreach ($resultados as $linha) {
    $key = $linha['NomeCurso'] . '||' . $linha['NomeTurma'];
    if (!isset($tabela[$key])) {
        $tabela[$key] = ['Curso' => $linha['NomeCurso'], 'Turma' => $linha['NomeTurma']];
        foreach ($datas as $data) $tabela[$key][$data] = 0;
    }
    $tabela[$key][$linha['Data']] = (int)$linha['TotalPresencas'];
}

$saida = [];
$contador = 1;
foreach ($tabela as $linha) {
    $linhaFormatada = ['No.' => $contador++, 'Curso' => $linha['Curso'], 'Turma' => $linha['Turma']];
    foreach ($datas as $data) {
        $linhaFormatada[date('d/m/Y', strtotime($data))] = $linha[$data];
    }
    $saida[] = $linhaFormatada;
}

echo json_encode($saida);
