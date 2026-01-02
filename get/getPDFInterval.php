<?php
session_start();

require_once __DIR__ . '/../conectabd/conexao.php';

$curso = $_GET['curso2'] ?? '';
$turma = $_GET['turma2'] ?? '';
$dataInicio = $_GET['dataInicio'] ?? '';
$dataFim = $_GET['dataFim'] ?? '';
$habilitado = $_GET['habilitado'] ?? 0; // 1 se o checkbox foi marcado, 0 caso contrário
$dataInicioFormatada = date('d/m/Y', strtotime($dataInicio));
$dataFimFormatada = date('d/m/Y', strtotime($dataFim));

// Converte as datas para o formato adequado (ano-mês-dia)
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
$sql .= " ORDER BY a.Nome, c.Data";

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

// Processa os dados para criar a tabela
$tabela = [];
$alunos = [];
$dias = [];
$dias2 = [];
$cursoNome = $data[0]['NomeCurso'];
$turmaNome = $data[0]['NomeTurma'];
$maxAlunoLength = 0;

foreach ($data as $row) {
    $aluno = $row['Aluno'];
    $dia = $row['Dia'];
    $diaCompleto = sprintf("%02d/%02d/%02d", $row['Dia'], $row['Mes'], $row['Ano']);
    $status = $row['presenca'] ? 'P' : ($row['falta'] ? 'F' : ($row['faltajust'] ? 'FJ' : 'NA'));

    if (!isset($tabela[$aluno])) {
        $tabela[$aluno] = [];
        $alunos[] = $aluno;
        $maxAlunoLength = max($maxAlunoLength, strlen($aluno)); // Calcula o comprimento do maior nome
    }

    if (!in_array($dia, $dias2)) {
        $dias2[] = $dia;
    }

    if (!in_array($diaCompleto, $dias)) {
        $dias[] = $diaCompleto;
    }

    // Preenche todos os dias com "NA" (Não Aplicável) antes de adicionar os valores reais
    if (!isset($tabela[$aluno])) {
        $tabela[$aluno] = array_fill_keys($dias2, 'NA'); // 'NA' será o padrão se não houver registro
    }

    // Preenche todos os dias com "NA" antes de adicionar os valores reais
    if (!isset($tabela[$aluno])) {
        $tabela[$aluno] = array_fill_keys($dias, 'NA');
    }


    // Atualiza os valores reais (P, F, FJ)
    $tabela[$aluno][$dia] = $status;
}

//sort($dias);
usort($dias, function ($a, $b) {
    $partsA = explode('/', $a); // Divide a string "dd/mm/yyyy"
    $partsB = explode('/', $b);

    $dataA = DateTime::createFromFormat('d/m/Y', $partsA[0] . '/' . $partsA[1] . '/' . $partsA[2]);
    $dataB = DateTime::createFromFormat('d/m/Y', $partsB[0] . '/' . $partsB[1] . '/' . $partsB[2]);

    return $dataA <=> $dataB;
});


// Remove o ano, mantendo apenas "dd/mm"
$dias = array_map(function ($data) {
    $parts = explode('/', $data);
    return $parts[0] . '/' . $parts[1];
}, $dias);

// Codifica os dados para JSON
$jsonAlunos = json_encode($alunos);
$jsonDias = json_encode($dias);
$jsonDias2 = json_encode($dias2);
$jsonTabela = json_encode($tabela);

// Determina se o layout será Retrato (Portrait) ou Paisagem (Landscape)
$isLandscape = count($dias) > 10;
$baseWidth = $isLandscape ? 297 : 210; // Paisagem = 297mm, Retrato = 210mm
$pageHeight = $isLandscape ? 210 : 297; // Paisagem = 210mm, Retrato = 297mm
$margin = 20;
$usableWidth = $baseWidth - $margin;

$numWidth = 15;
$alunoWidth = 70;
$diasWidth = $usableWidth - $numWidth - $alunoWidth;
$diaWidth = $diasWidth / count($dias);

// Passa a variável de orientação para o JavaScript
$orientation = $isLandscape ? 'landscape' : 'portrait';


echo "<script src='https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js'></script>";

echo "<script>
    const numWidth = $numWidth; // Largura fixa para a coluna 'Nº'
    const alunoWidth = $alunoWidth; // Largura fixa para a coluna 'Aluno'
    const diaWidth = $diaWidth; // Largura calculada para cada coluna de dias
    document.addEventListener('DOMContentLoaded', function() {
        const { jsPDF } = window.jspdf;
        const orientation = '$orientation'; // Recebe a orientação definida no PHP
        const doc = new jsPDF({ orientation: orientation });


        // Dados do PHP
        const alunos = $jsonAlunos;
        const dias = $jsonDias;
        const dias2 = $jsonDias2;
        const tabela = $jsonTabela;

        const cursoNome = '$cursoNome';
        const turmaNome = '$turmaNome';
        const mesAno = '$dataInicioFormatada a $dataFimFormatada';

        const pageHeight = $pageHeight;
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
            doc.text(`Intervalo: {$dataInicioFormatada} a {$dataFimFormatada}`, 10, currentY + 14);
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
                const x = 10 + numWidth + alunoWidth + index * diaWidth; // Posição X da célula
                const y = currentY + cellHeight; // Posição Y da célula

                // Desenha a célula para o dia
                doc.rect(x, y, diaWidth, cellHeight, 'S');

                // Garante que a transformação afete apenas esse texto
                doc.saveGraphicsState();

                // Move o ponto de origem para o centro da célula
                doc.setFontSize(8); // Reduz um pouco a fonte para encaixar melhor
                const textX = x + 4 + diaWidth / 2; // Centraliza no eixo X
                const textY = y + 3 + cellHeight / 2; // Centraliza no eixo Y
                doc.text(String(dia), textX, textY, { align: 'center', angle: 90 });

                doc.restoreGraphicsState(); // Restaura o estado original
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

                dias2.forEach((dia, index) => {
                    const x = 10 + numWidth + alunoWidth + index * diaWidth;
                    const status = tabela[aluno][dia] || 'NA';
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
