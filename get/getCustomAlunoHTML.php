<?php
session_set_cookie_params(['httponly' => true]);
session_start();
session_regenerate_id(true);
date_default_timezone_set('America/Sao_Paulo');

require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php';

$curso = $_POST['curso'] ?? '';
$turma = $_POST['turma'] ?? '';
$matriculasAtivas = (!empty($_POST['matriculasAtivas']) && $_POST['matriculasAtivas'] === 'on') ? 1 : 0;
$colunasSelecionadas = $_POST['colunas'] ?? [];

if (empty($curso) || empty($colunasSelecionadas)) {
    echo "<p style='color: red;'>Parâmetros inválidos ou nenhum campo selecionado.</p>";
    exit;
}

// Mapeamento das colunas permitidas
$colunasValidas = [
    'Nome' => 'a.Nome',
    'Nascimento' => 'a.Nascimento',
    'Endereco' => 'a.Endereco',
    'Cidade' => 'a.Cidade',
    'UF' => 'a.UF',
    'NomeCurso' => 'cu.NomeCurso',
    'NomeTurma' => 't.NomeTurma',
    'CPF' => 'a.CPF',
    'Bairro' => 'a.Bairro',
    'Telefone' => 'a.Telefone',
    'WhatsApp' => 'a.WhatsApp'
];

$colunasSQL = [];
foreach ($colunasSelecionadas as $coluna) {
    if (isset($colunasValidas[$coluna])) {
        $colunasSQL[] = $colunasValidas[$coluna] . " AS `{$coluna}`";
    }
}

if (empty($colunasSQL)) {
    echo "<p style='color: red;'>Nenhuma coluna válida selecionada.</p>";
    exit;
}

$sql = "SELECT " . implode(", ", $colunasSQL) . "
        FROM tbMatricula m
        INNER JOIN tbAluno a ON a.IdUsuario = m.IdUsuario
        INNER JOIN tbCurso cu ON cu.IdCurso = m.IdCurso
        INNER JOIN tbTurma t ON t.IdTurma = m.IdTurma
        WHERE m.IdCurso = ? AND a.Nome IS NOT NULL AND a.Nome != ''";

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

if (empty($dados)) {
    echo "<p style='color: orange;'>Nenhum dado encontrado com os filtros aplicados.</p>";
    exit;
}

// Cabeçalho da tabela
echo '
<style>
    thead {
        text-align: center;
        color: white;
    }

    th {
        background-color: rgb(83, 37, 126) !important;
    }

    tr:nth-child(even) {
        background-color: rgb(205, 241, 213);
    }

    tr:nth-child(odd) {
        background-color: #fff;
    }
</style>';

echo "<table class='table'>";
echo "<thead><tr><th>Ordem</th>";
foreach ($colunasSelecionadas as $coluna) {
    echo "<th>{$coluna}</th>";
}
echo "</tr></thead><tbody>";

// Dados da tabela
foreach ($dados as $index => $linha) {
    echo "<tr><td>" . ($index + 1) . "</td>";
    foreach ($colunasSelecionadas as $coluna) {
        echo "<td>" . htmlspecialchars($linha[$coluna] ?? '') . "</td>";
    }
    echo "</tr>";
}

echo "</tbody></table>";
