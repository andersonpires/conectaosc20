<?php
session_set_cookie_params(['httponly' => true]);
session_start();
session_regenerate_id(true);
date_default_timezone_set('America/Sao_Paulo');
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php';

$curso = $_GET['curso2'] ?? '';
$turma = $_GET['turma2'] ?? '';
$dataInicio = $_GET['dataInicio'] ?? '';
$dataFim = $_GET['dataFim'] ?? '';
$habilitado = $_GET['habilitado2'] ?? 0; // 1 se o checkbox foi marcado, 0 caso contrário
$turmaInterval = $_GET['turmaInterval'] ?? 0; // Se não estiver definido, assume 0 (desativado)

$dataInicio = date('Y-m-d', strtotime($dataInicio));
$dataFim = date('Y-m-d', strtotime($dataFim));

// Consulta ao banco de dados para obter os dados necessários
$sql = "SELECT a.Nome AS Aluno, c.Dia, c.Mes, c.Ano, c.Data, c.presenca, c.falta, c.faltajust, 
                   cu.NomeCurso, t.NomeTurma, a.Habilitado
            FROM tbChamada c
            INNER JOIN tbAluno a ON c.IdAluno = a.IdUsuario
            INNER JOIN tbCurso cu ON c.IdCurso = cu.IdCurso
            INNER JOIN tbTurma t ON c.IdTurma = t.IdTurma";

// Garante que a filtragem por matrícula acontece antes do WHERE
if ($habilitado == 1) {
    $sql .= " INNER JOIN tbMatricula m ON c.IdMatricula = m.IdMatricula AND a.Habilitado = 1";
}

// Começa a parte do WHERE
$sql .= " WHERE c.IdCurso = ? AND c.Data >= ? AND c.Data <= ? 
          AND (c.presenca = 1 OR c.falta = 1 OR c.faltajust = 1)";

// Adiciona a condição de IdTurma se não for "todas"
if ($turma !== "todas") {
    $sql .= " AND c.IdTurma = ?";
}

// Ordena os resultados

if ($turmaInterval == 1) {
    $sql .= " ORDER BY t.NomeTurma, a.Nome, c.Data";
} else {
    $sql .= " ORDER BY a.Nome, c.Data";
}

// Prepara a query
$stmt = $pdo->prepare($sql);

// Executa a query de forma condicional
if ($turma !== "todas") {
    $stmt->execute([$curso, $dataInicio, $dataFim, $turma]);
} else {
    $stmt->execute([$curso, $dataInicio, $dataFim]);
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
    $dataCompleta = $row['Data']; // Agora, usando diretamente c.Data no formato 'Ano-Mês-Dia'
    $status = $row['presenca'] ? 'P' : ($row['falta'] ? 'F' : ($row['faltajust'] ? 'FJ' : 'NA'));

    if (!isset($tabela[$aluno])) {
        $tabela[$aluno] = [];
        $alunos[] = $aluno;
    }

    if (!in_array($dataCompleta, $dias)) {
        $dias[] = $dataCompleta;
    }

    $tabela[$aluno][$dataCompleta] = $status;
}

// Ordena os dias
usort($dias, function ($a, $b) {
    $data_a = new DateTime($a);
    $data_b = new DateTime($b);
    return $data_a <=> $data_b;
});

$excelData = [];

// Cabeçalho inicial com informações
$excelData[] = ["SISTEMA DE FREQUÊNCIA"];
$excelData[] = ["Curso: " . $cursoNome];
$excelData[] = ["Turma: " . $turmaNome];
$excelData[] = ["De " . date('d/m/Y', strtotime($dataInicio)) . " a " . date('d/m/Y', strtotime($dataFim))];
$excelData[] = [""]; // Linha vazia para separação

// Cabeçalhos da tabela (apenas os dias com registros)
$headerRow = ["Nº", "Nome do Aluno"];
if ($turmaInterval == 1) {
    $headerRow[] = "Turma";
}
$headerRow = array_merge($headerRow, ["Qtd P", "Qtd F", "Qtd FJ", "Qtd Aulas"]);
$headerRow = array_merge($headerRow, array_map(function ($dia) {
    return date('d/m/y', strtotime($dia));
}, $dias));

$excelData[] = $headerRow;


// Preenchendo os dados dos alunos
foreach ($alunos as $index => $aluno) {
    $rowData = [$index + 1, $aluno];
    if ($turmaInterval == 1) {
        $rowData[] = $data[array_search($aluno, array_column($data, 'Aluno'))]['NomeTurma'];
    }

    // Contagem de presenças, faltas, FJ
    $totalP = $totalF = $totalFJ = 0;
    foreach ($dias as $dia) {
        $status = $tabela[$aluno][$dia] ?? 'NA';
        if ($status === 'P') $totalP++;
        if ($status === 'F') $totalF++;
        if ($status === 'FJ') $totalFJ++;
    }
    $totalAulas = $totalP + $totalF + $totalFJ;
    $rowData[] = $totalP;
    $rowData[] = $totalF;
    $rowData[] = $totalFJ;
    $rowData[] = $totalAulas;

    // Agora adiciona os dias
    foreach ($dias as $dia) {
        $rowData[] = $tabela[$aluno][$dia] ?? 'NA';
    }


    $excelData[] = $rowData;
}


$excelData[] = [""]; // Linha vazia para separação
$excelData[] = ["Obs.: P = Presença; F = Falta; FJ = Falta Justificada; e NA = Não se Aplica."];

// Envia os dados como JSON para a exportação para Excel
echo json_encode($excelData);
exit;
