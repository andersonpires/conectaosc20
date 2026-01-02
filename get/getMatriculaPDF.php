<?php
session_set_cookie_params(['httponly' => true]);
session_start();
session_regenerate_id(true);
date_default_timezone_set('America/Sao_Paulo');

require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php';

$curso = $_GET['curso'] ?? '';
$turma = $_GET['turma'] ?? '';

// Caminho da imagem
$logoPath = $_SESSION['BASE_PATH'] . '/assets/img/sistema/logo-bgbranco.png';

if (file_exists($logoPath)) {
    $imageData = file_get_contents($logoPath);
    $base64Image = base64_encode($imageData);
    $logoBase64 = 'data:image/png;base64,' . $base64Image;
} else {
    echo 'Imagem não encontrada.';
    exit;
}

$sql = "SELECT a.Nome, a.Nascimento, a.Endereco, a.Bairro, a.Cidade, a.UF, 
               cu.NomeCurso, t.NomeTurma, a.Habilitado
        FROM tbMatricula m
        INNER JOIN tbAluno a ON m.IdUsuario = a.IdUsuario
        INNER JOIN tbCurso cu ON m.IdCurso = cu.IdCurso
        INNER JOIN tbTurma t ON m.IdTurma = t.IdTurma
        WHERE m.IdCurso = ? AND m.Habilitado = 1";

if ($turma !== "todas") {
    $sql .= " AND m.IdTurma = ?";
}
$sql .= " ORDER BY a.Nome";

$stmt = $pdo->prepare($sql);
if ($turma !== "todas") {
    $stmt->execute([$curso, $turma]);
} else {
    $stmt->execute([$curso]);
}
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($data)) {
    echo '<script> alert("Nenhum dado encontrado para os critérios selecionados."); window.close(); </script>';
    exit;
}

$jsonData = json_encode($data, JSON_UNESCAPED_UNICODE);
$cursoNome = $data[0]['NomeCurso'];
$turmaNome = $data[0]['NomeTurma'];
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Relatório de Matriculados</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
</head>

<body>
    <script>
        window.onload = async function () {
            // Aguarda carregar jsPDF corretamente
            const jspdfModule = await window.jspdf;
            const doc = new jspdfModule.jsPDF('landscape');
            const data = <?= $jsonData ?>;
            const cursoNome = "<?= addslashes($cursoNome) ?>";
            const turmaNome = "<?= addslashes($turmaNome) ?>";

            const marginTop = 20,
                marginBottom = 15,
                pageHeight = doc.internal.pageSize.height;
            const xPos = 10,
                colWidths = [10, 90, 25, 150],
                cellHeight = 10;
            let currentY = marginTop,
                pageNumber = 1;

            doc.setFontSize(12);
            doc.text('Curso: ' + cursoNome, xPos, currentY);
            doc.text('Turma: ' + turmaNome, xPos, currentY + 7);
            currentY += 15;

            doc.setFont('helvetica', 'bold').setFontSize(10);
            const headers = ['Nº', 'Beneficiários', 'Dt. Nasc.', 'Endereço'];
            let x = xPos;
            headers.forEach((header, index) => {
                doc.rect(x, currentY, colWidths[index], cellHeight, 'S');
                doc.text(header, x + 2, currentY + 7);
                x += colWidths[index];
            });
            currentY += cellHeight;
            doc.setFont('helvetica', 'normal');

            data.forEach((row, index) => {
                x = xPos;
                doc.rect(x, currentY, colWidths[0], cellHeight, 'S');
                doc.text(String(index + 1), x + 1, currentY + 7);
                x += colWidths[0];

                doc.rect(x, currentY, colWidths[1], cellHeight, 'S');
                const nomeSplit = doc.splitTextToSize(row.Nome, colWidths[1] - 4);
                doc.text(nomeSplit, x + 2, currentY + 7);
                x += colWidths[1];

                doc.rect(x, currentY, colWidths[2], cellHeight, 'S');
                doc.text(row.Nascimento, x + 2, currentY + 7);
                x += colWidths[2];

                doc.rect(x, currentY, colWidths[3], cellHeight, 'S');
                const endereco = `${row.Endereco} - ${row.Bairro} - ${row.Cidade}/${row.UF}`;
                const enderecoSplit = doc.splitTextToSize(endereco, colWidths[3] - 4);
                doc.text(enderecoSplit, x + 2, currentY + 7);

                const maxLines = Math.max(nomeSplit.length, enderecoSplit.length);
                currentY += (cellHeight * maxLines);
                doc.text('Página ' + pageNumber, xPos + 260, pageHeight - marginBottom + 6);

                if (currentY + (cellHeight * maxLines) > pageHeight - marginBottom) {
                    doc.addPage();
                    currentY = marginTop;

                    doc.setFontSize(12);
                    doc.text('Curso: ' + cursoNome, xPos, currentY);
                    doc.text('Turma: ' + turmaNome, xPos, currentY + 7);
                    currentY += 15;

                    doc.setFont('helvetica', 'bold').setFontSize(10);
                    x = xPos;
                    headers.forEach((header, index) => {
                        doc.rect(x, currentY, colWidths[index], cellHeight, 'S');
                        doc.text(header, x + 2, currentY + 7);
                        x += colWidths[index];
                    });
                    currentY += cellHeight;
                    doc.setFont('helvetica', 'normal');
                    pageNumber++;
                }
            });

            doc.output('dataurlnewwindow');
            setTimeout(() => {
                window.close();
            }, 3000);
        };
    </script>
</body>

</html>
