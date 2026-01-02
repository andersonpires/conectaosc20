<?php
session_set_cookie_params(['httponly' => true]);
session_start();
session_regenerate_id(true);
date_default_timezone_set('America/Sao_Paulo');
header('Content-Type: application/json');

require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php';

$curso = $_POST['curso'] ?? '';
$turma = $_POST['turma'] ?? '';
$matriculasAtivas = (!empty($_POST['matriculasAtivas']) && $_POST['matriculasAtivas'] === 'on') ? 1 : 0;
$colunasSelecionadas = $_POST['colunas'] ?? [];

if (empty($curso) || empty($colunasSelecionadas)) {
    echo json_encode([]);
    exit;
}

$colunasValidas = [
    'Nome' => 'a.Nome',
    'Nascimento' => 'a.Nascimento',
    'Endereco' => 'a.Endereco',
    'Cidade' => 'a.Cidade',
    'UF' => 'a.UF',
    'CPF' => 'a.CPF',
    'Bairro' => 'a.Bairro',
    'Telefone' => 'a.Telefone',
    'WhatsApp' => 'a.WhatsApp',
    'NomeCurso' => 'cu.NomeCurso',
    'NomeTurma' => 't.NomeTurma'
];

$colunasSQL = [];
foreach ($colunasSelecionadas as $coluna) {
    if (isset($colunasValidas[$coluna])) {
        $colunasSQL[] = $colunasValidas[$coluna] . " AS " . $coluna;
    }
}

if (empty($colunasSQL)) {
    echo json_encode([]);
    exit;
}

$sql = "SELECT " . implode(", ", $colunasSQL) . "
        FROM tbMatricula m
        INNER JOIN tbAluno a ON a.IdUsuario = m.IdUsuario
        INNER JOIN tbCurso cu ON cu.IdCurso = m.IdCurso
        INNER JOIN tbTurma t ON t.IdTurma = m.IdTurma
        WHERE m.IdCurso = ?";

$params = [$curso];

if (!empty($turma) && $turma !== 'todas') {
    $sql .= " AND m.IdTurma = ?";
    $params[] = $turma;
}

if ($matriculasAtivas == 1) {
    $sql .= " AND m.Habilitado = 1";
}

$sql .= " ORDER BY a.Nome";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Remove registros onde Nome está vazio
$dadosFiltrados = array_filter($dados, function($row) {
    return !empty($row['Nome']);
});

echo json_encode(array_values($dadosFiltrados));
exit;
