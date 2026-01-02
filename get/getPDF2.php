<?php
session_set_cookie_params(['httponly' => true]);
session_start();
session_regenerate_id(true);
date_default_timezone_set('America/Sao_Paulo');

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

// Prepara e executa a query de acordo com os parâmetros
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

// Processa os dados para criar a tabela
$tabela = [];
$alunos = [];
$dias = [];
$cursoNome = $data[0]['NomeCurso'];
$turmaNome = $data[0]['NomeTurma'];
$maxAlunoLength = 0;

foreach ($data as $row) {
    $aluno = $row['Aluno'];
    $dia = $row['Dia'];
    $status = $row['presenca'] ? 'P' : ($row['falta'] ? 'F' : ($row['faltajust'] ? 'FJ' : ''));

    if (!isset($tabela[$aluno])) {
        $tabela[$aluno] = [];
        $alunos[] = $aluno;
        $maxAlunoLength = max($maxAlunoLength, strlen($aluno)); // Calcula o comprimento do maior nome
    }

    if (!in_array($dia, $dias)) {
        $dias[] = $dia;
    }

    $tabela[$aluno][$dia] = $status;
}

sort($dias);

// Codifica os dados para JSON
$jsonAlunos = json_encode($alunos);
$jsonDias = json_encode($dias);
$jsonTabela = json_encode($tabela);

// Calcula largura dinâmica
$baseWidth = 210; // Largura total da página A4 em mm
$margin = 20; // Margens (10mm de cada lado)
$usableWidth = $baseWidth - $margin; // Largura útil para a tabela

$numWidth = 15; // Largura fixa para a coluna 'Nº'
$alunoWidth = 70; // Largura fixa para a coluna 'Aluno'
$diasWidth = $usableWidth - $numWidth - $alunoWidth; // Largura restante para os dias
$diaWidth = $diasWidth / count($dias); // Largura de cada dia

echo "<script src='https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js'></script>";

echo "<script>
    const numWidth = $numWidth; // Largura fixa para a coluna 'Nº'
    const alunoWidth = $alunoWidth; // Largura fixa para a coluna 'Aluno'
    const diaWidth = $diaWidth; // Largura calculada para cada coluna de dias
    document.addEventListener('DOMContentLoaded', function() {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();

        // Dados do PHP
        const alunos = $jsonAlunos;
        const dias = $jsonDias;
        const tabela = $jsonTabela;

        const cursoNome = '$cursoNome';
        const turmaNome = '$turmaNome';
        const mesAno = '$mes/$ano';

        const pageHeight = 297;
        const marginTop = 20;
        const marginBottom = 20;
        const contentHeight = pageHeight - marginTop - marginBottom;
        const cellHeight = 10;
        const alunoWidth = $alunoWidth; // Largura dinâmica para coluna Aluno
        const diaWidth = $diaWidth;  // Largura calculada para colunas de Dia
        const lineWidth = alunoWidth + dias.length * diaWidth; // Largura total da tabela
        let currentY = marginTop;

        const pageHeader = () => {
            doc.setFontSize(12);
            doc.text(`Curso: {$cursoNome}`, 10, currentY);
            doc.text(`Turma: {$turmaNome}`, 10, currentY + 7);
            doc.text(`Mês/Ano: {$mes}/{$ano}`, 10, currentY + 14);
            currentY += 20;
        };

        const header = () => {
            doc.setFont('helvetica', 'bold'); // Define a fonte Helvetica em negrito
            doc.setFontSize(10);
            doc.setLineWidth(0.2);

            /* Desenha a célula 'Nº' com duas linhas */
            doc.rect(10, currentY, numWidth, cellHeight * 2, 'S');
            doc.text('Nº', 10 + numWidth / 2, currentY + cellHeight, { align: 'center', baseline: 'middle' });

            /* Desenha a célula 'NOME DOS ALUNOS' com duas linhas */
            doc.rect(10 + numWidth, currentY, alunoWidth, cellHeight * 2, 'S');
            doc.text('NOME DOS ALUNOS', 10 + numWidth + alunoWidth / 2, currentY + cellHeight, { align: 'center', baseline: 'middle' });

            /* Desenha a célula 'DATAS' mesclada para a primeira linha */
            const diasTotalWidth = dias.length * diaWidth;
            doc.rect(10 + numWidth + alunoWidth, currentY, diasTotalWidth, cellHeight, 'S');
            doc.text('DATAS', 10 + numWidth + alunoWidth + diasTotalWidth / 2, currentY + cellHeight / 2, { align: 'center', baseline: 'middle' });

            /* Desenha as células individuais para os dias (na segunda linha) */
            doc.setFont('helvetica', 'normal'); // Retorna à fonte normal para os dias
            dias.forEach((dia, index) => {
                const x = 10 + numWidth + alunoWidth + index * diaWidth;
                doc.rect(x, currentY + cellHeight, diaWidth, cellHeight, 'S'); // Segunda linha
                doc.text(String(dia), x + diaWidth / 2, currentY + cellHeight + cellHeight / 2, { align: 'center', baseline: 'middle' });
            });

            currentY += cellHeight * 2; // Move para a próxima linha
        };

        const footer = (pageNum, totalPages) => {
            doc.setFontSize(10);
            doc.text('Data de emissão: " . date('d/m/Y') . "', 10, pageHeight - marginBottom);
            doc.text('Página ' + pageNum + '/' + totalPages, 190, pageHeight - marginBottom, { align: 'right' });
        };

        const drawTable = () => {
            let pageNum = 1; // Número da página inicial
            const totalPages = Math.ceil((alunos.length * cellHeight) / contentHeight);

            doc.setFont('helvetica'); // Use uma fonte disponível
            doc.setFontSize(10);

            alunos.forEach((aluno, index) => {
                if (currentY + cellHeight > contentHeight) {
                    footer(pageNum, totalPages); // Adiciona o rodapé na página atual
                    doc.addPage();
                    pageNum++;
                    currentY = marginTop;
                    pageHeader();
                    header();
                }

                // Conteúdo da tabela
                doc.rect(10, currentY, numWidth, cellHeight, 'S');
                doc.text(String(index + 1), 10 + numWidth / 2, currentY + 7, { align: 'center' });

                doc.rect(10 + numWidth, currentY, alunoWidth, cellHeight, 'S');
                doc.text(aluno, 10 + numWidth + 2, currentY + 7);

                dias.forEach((dia, index) => {
                    const x = 10 + numWidth + alunoWidth + index * diaWidth;
                    const status = tabela[aluno][dia] || '';
                    doc.rect(x, currentY, diaWidth, cellHeight, 'S');
                    doc.text(status, x + diaWidth / 2, currentY + 7, { align: 'center' });
                });

                currentY += cellHeight;
            });

            // Adiciona o rodapé na última página
            footer(pageNum, totalPages);
        };

        let pageNum = 1;
        let totalPages = Math.ceil((alunos.length * cellHeight) / contentHeight);

        pageHeader();
        header();
        drawTable();

        doc.output('dataurlnewwindow');
        setTimeout(() => {
            window.close(); // Fecha a aba atual após abrir o PDF
        }, 3000);

    });
</script>";
