<?php
session_set_cookie_params(['httponly' => true]);
session_start();
session_regenerate_id(true);
date_default_timezone_set('America/Sao_Paulo');
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php';

$curso = $_GET['curso'] ?? '';
$turma = $_GET['turma'] ?? '';
$mesAno = $_GET['mesAno'] ?? '';
$habilitado = $_GET['habilitado'] ?? 0; // 1 se o checkbox foi marcado, 0 caso contrário

list($ano, $mes) = explode('-', $mesAno);

// Consulta ao banco de dados para obter os dados necessários
$sql = "SELECT a.Nome AS Aluno, c.Dia, c.presenca, c.falta, c.faltajust,
               cu.NomeCurso, t.NomeTurma
        FROM tbChamada c
        INNER JOIN tbAluno a ON c.IdAluno = a.IdUsuario
        INNER JOIN tbCurso cu ON c.IdCurso = cu.IdCurso
        INNER JOIN tbTurma t ON c.IdTurma = t.IdTurma
        WHERE c.IdCurso = ? AND c.Mes = ? AND c.Ano = ?";

// Adiciona a condição de IdTurma apenas se não for "todas"
if ($turma !== "todas") {
    $sql .= " AND c.IdTurma = ?";
}

// Adiciona a condição de alunos habilitados se necessário
if ($habilitado == 1) {
    $sql .= " AND a.Habilitado = 1";
}

$sql .= " AND (c.presenca = 1 OR c.falta = 1 OR c.faltajust = 1) ORDER BY a.Nome, c.Dia";

// Prepara a query
$stmt = $pdo->prepare($sql);

// Executa a query de forma condicional
if ($turma !== "todas") {
    $stmt->execute([$curso, $mes, $ano, $turma]);
} else {
    $stmt->execute([$curso, $mes, $ano]);
}

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);


if (empty($data)) {
    echo '<script> alert("Nenhum dado encontrado para os critérios selecionados."); window.close(); </script>';
    exit;
}

// Processamento dos dados para tabulação
$tabela = [];
$alunos = [];
$dias = [];
$cursoNome = $data[0]['NomeCurso'];
$turmaNome = $data[0]['NomeTurma'];

foreach ($data as $row) {
    $aluno = $row['Aluno'];
    $dia = $row['Dia'];
    $status = $row['presenca'] ? 'P' : ($row['falta'] ? 'F' : ($row['faltajust'] ? 'FJ' : 'NA'));

    if (!isset($tabela[$aluno])) {
        $tabela[$aluno] = [];
        $alunos[] = $aluno;
    }

    if (!in_array($dia, $dias)) {
        $dias[] = $dia;
    }

    $tabela[$aluno][$dia] = $status;
}

sort($dias);

$excelData = [];

// Cabeçalho inicial com informações
$excelData[] = ["SISTEMA DE FREQUÊNCIA"];
$excelData[] = ["Curso: " . $cursoNome];
$excelData[] = ["Turma: " . $turmaNome];
$excelData[] = ["Mês/Ano: " . "$mes/$ano"];
$excelData[] = [""]; // Linha vazia para separação

// Cabeçalhos da tabela (apenas os dias com registros)
$headerRow = array_merge(["Nº", "Nome do Aluno"], $dias);
$excelData[] = $headerRow;

// Preenchendo os dados dos alunos
foreach ($alunos as $index => $aluno) {
    $rowData = [$index + 1, $aluno];

    foreach ($dias as $dia) {
        $rowData[] = isset($tabela[$aluno][$dia]) ? $tabela[$aluno][$dia] : 'NA';
    }

    $excelData[] = $rowData;
}
$excelData[] = ["Obs.: P = Presença; F = Falta; FJ = Falta Justificada; e NA = Não se Aplica."];
echo json_encode($excelData);
exit;
