<?php
session_set_cookie_params(['httponly' => true]);
ini_set('session.gc_maxlifetime', 86400);
session_start();
session_regenerate_id(true);
date_default_timezone_set('America/Sao_Paulo');

// =====================================
//  CHECK DE LOGIN + TOKEN
// =====================================
if (!isset($_SESSION['BASE_PATH']) || !isset($_SESSION['BASE_URL'])) {
    $redirect_url = urlencode($_SERVER['REQUEST_URI']);
    header("Location: " . $_SESSION['BASE_URL'] . "/login.php?redirect={$redirect_url}");
    exit;
}

require_once $_SESSION['BASE_PATH'] . '/checa-token.php';
require_once $_SESSION['BASE_PATH'] . '/lib/tcpdf/tcpdf.php';
require_once $_SESSION['BASE_PATH'] . '/lib/tcpdf/fpdi/autoload.php';

use setasign\Fpdi\Tcpdf\Fpdi;

// =====================================
//  DADOS DO USUÁRIO
// =====================================
$idColab   = $_SESSION['Cod'];
$nomeColab = $_SESSION['Nome'];

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <?php require_once $_SESSION['BASE_PATH'] . '/template/header.php'; ?>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>

<body>
    <div class="wrapper">

        <?php require_once $_SESSION['BASE_PATH'] . '/template/menu.php'; ?>

        <div class="main">

            <?php require_once $_SESSION['BASE_PATH'] . '/template/topo.php'; ?>
            <script src="<?php echo $_SESSION['BASE_URL']; ?>/assets/js/app.js"></script>
            <main class="content">
                <div class="container-fluid p-0">

                    <?php

                    // define('K_PATH_FONTS', $_SESSION['BASE_PATH'] . '/lib/tcpdf/fonts/');

                    // ==========================================================
                    //  PASTAS DO SISTEMA
                    // ==========================================================
                    $pathBase      = $_SESSION['BASE_PATH'] . "/app/assinatura/";
                    $pathOriginais = $pathBase . "originais/";
                    $pathFinais    = $pathBase . "assinados/";
                    $pathQR        = $pathBase . "qrcodes/";

                    $tokenQR = "23083|xIkXyKYtUHwxOrhuZK6ej7ZuxkHbAOPK";  // TOKEN REAL DA INVERTEXTO

                    $msg = "";

                    // ==========================================================
                    //  PROCESSAMENTO DO FORMULÁRIO
                    // ==========================================================
                    if (isset($_POST['enviar'])) {

                        $xPos = intval($_POST['xpos']);
                        $yPos = intval($_POST['ypos']);

                        $file = $_FILES['pdf'];

                        if ($file['error'] === 0) {

                            if ($file['size'] > (5 * 1024 * 1024)) {
                                $msg = "<div class='alert alert-danger'>Arquivo maior que 5MB!</div>";
                            } else {

                                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

                                if ($ext !== "pdf") {
                                    $msg = "<div class='alert alert-danger'>Só é permitido PDF!</div>";
                                } else {

                                    // gera código único
                                    $timestamp  = time();
                                    $codigoBase = base64_encode($timestamp . "_" . $idColab);

                                    $nomeOriginal    = basename($file['name']);
                                    $nomeNovoArquivo = "pdf_" . $timestamp . "_" . $idColab . ".pdf";

                                    $pathOriginalPDF = $pathOriginais . $nomeNovoArquivo;
                                    $pathFinalPDF    = $pathFinais . $nomeNovoArquivo;

                                    if (move_uploaded_file($file['tmp_name'], $pathOriginalPDF)) {

                                        // ---------------------------------------------
                                        // LINK PÚBLICO DO PDF FINAL PARA O QR CODE
                                        // ---------------------------------------------
                                        $linkArquivoFinal = "https://www.iteva.com.br" . $_SESSION['BASE_URL'] . "/app/assinatura/assinados/" . $nomeNovoArquivo;

                                        // ---------------------------------------------
                                        // QR CODE APONTA DIRETAMENTE PARA O ARQUIVO ASSINADO
                                        // ---------------------------------------------
                                        $qrURL  = "https://api.invertexto.com/v1/qrcode?token={$tokenQR}&text=" . urlencode($linkArquivoFinal);
                                        $qrData = file_get_contents($qrURL);


                                        if (!$qrData) {
                                            $msg = "<div class='alert alert-danger'>Erro ao gerar QR Code!</div>";
                                        } else {

                                            $qrFile = $pathQR . $codigoBase . ".png";
                                            file_put_contents($qrFile, $qrData);

                                            try {

                                                // ---------------------------------------------
                                                // CARREGA PDF COM FPDI 2.x + TCPDF
                                                // ---------------------------------------------
                                                $pdf = new Fpdi();

                                                $pageCount = $pdf->setSourceFile($pathOriginalPDF);

                                                // Fonte Licorice-Regular
                                                $fontFile = $_SESSION['BASE_PATH'] . "/lib/tcpdf/fonts/Licorice-Regular.ttf";
                                                $fontName = TCPDF_FONTS::addTTFfont($fontFile, 'TrueTypeUnicode', '', 32);

                                                // Nome completo conforme banco
                                                $nomeCompleto = $_SESSION['Nome'] . " " . $_SESSION['Sobrenome'];

                                                // Texto obrigatório de rodapé
                                                $textoRodape = "Este documento foi assinado digitalmente conforme padrão ITEVA. "
                                                    . "Para conferir a autenticidade da assinatura acesse https://iteva.com.br/conectaosc/assinaturadigital";

                                                $pdf->SetAutoPageBreak(false, 0);
                                                $pdf->startPageGroup();

                                                for ($i = 1; $i <= $pageCount; $i++) {

                                                    $tplIdx = $pdf->importPage($i);
                                                    $size   = $pdf->getTemplateSize($tplIdx);

                                                    $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);

                                                    // --- aplica template (sempre primeiro) ---
                                                    $pdf->useTemplate($tplIdx, 0, 0, $size['width'], $size['height'], true);

                                                    // ============================================================
                                                    // 1) Rodapé apenas nas páginas do início (exceto a última)
                                                    // ============================================================
                                                    if ($i < $pageCount) {

                                                        $pdf->SetFont('helvetica', '', 6);
                                                        $pdf->SetTextColor(80, 80, 80);

                                                        // posição do rodapé
                                                        $pdf->SetXY(10, $size['height'] - 10);

                                                        $pdf->Cell(
                                                            $size['width'] - 20,
                                                            5,
                                                            "Documento assinado digitalmente conforme padrão ITEVA. Confira a autenticidade acessando https://iteva.com.br/conectaosc/assinaturadigital",
                                                            0,
                                                            0,
                                                            'C'
                                                        );
                                                    }

                                                    // ============================================================
                                                    // 2) Assinatura + QR Code + textos APENAS na última página
                                                    // ============================================================
                                                    if ($i == $pageCount) {

                                                        // Nome completo
                                                        $nomeCompleto = $_SESSION['Nome'] . " " . $_SESSION['Sobrenome'];
                                                        $nomeUpper    = mb_strtoupper($nomeCompleto, 'UTF-8');

                                                        // Ajustes de dimensões reais da página
                                                        $offsetX    = isset($size['x']) ? $size['x'] : 0;
                                                        $offsetY    = isset($size['y']) ? $size['y'] : 0;
                                                        $pageWidth  = $size['width'];
                                                        $pageHeight = $size['height'];

                                                        // Posição corrigida dentro da página
                                                        $realX = $offsetX + $xPos;
                                                        $realY = $offsetY + $yPos;

                                                        // Margens de segurança
                                                        $maxX = $pageWidth  - 80;
                                                        $maxY = $pageHeight - 40;

                                                        if ($realX < 0)     $realX = 0;
                                                        if ($realY < 0)     $realY = 0;
                                                        if ($realX > $maxX) $realX = $maxX;
                                                        if ($realY > $maxY) $realY = $maxY;

                                                        // ------------------------------------------------------------
                                                        //  QR CODE à ESQUERDA da assinatura
                                                        // ------------------------------------------------------------
                                                        $qrX = $realX - 22;  // desloca para ESQUERDA
                                                        $qrY = $realY - 1;

                                                        // Impede que o QR fique fora da página
                                                        if ($qrX < 0) $qrX = 0;

                                                        $pdf->Image($qrFile, $qrX, $qrY, 18, 18, '', '', '', false, 300, '', false, false, 0);

                                                        // ------------------------------------------------------------
                                                        //  Assinatura cursiva ao lado do QR (à direita)
                                                        // ------------------------------------------------------------
                                                        $pdf->SetFont($fontName, '', 18);
                                                        $pdf->SetTextColor(0, 0, 0);

                                                        $assinaturaX = $qrX + 20;  // começa exatamente à direita do QR
                                                        $assinaturaY = $realY;

                                                        $pdf->SetXY($assinaturaX, $assinaturaY);
                                                        $pdf->Cell(0, 6, $nomeCompleto);

                                                        // ------------------------------------------------------------
                                                        // Texto: "Assinatura digital de:"
                                                        // ------------------------------------------------------------
                                                        $pdf->SetFont('helvetica', '', 8);
                                                        $pdf->SetXY($assinaturaX, $assinaturaY + 6);
                                                        $pdf->Cell(0, 5, "Assinatura digital de:");

                                                        // ------------------------------------------------------------
                                                        // Nome em caixa alta e negrito
                                                        // ------------------------------------------------------------
                                                        $pdf->SetFont('helvetica', 'B', 11);
                                                        $pdf->SetXY($assinaturaX, $assinaturaY + 11);
                                                        $pdf->Cell(0, 5, $nomeUpper);
                                                    }
                                                }

                                                // Salva PDF final
                                                $pdf->Output($pathFinalPDF, 'F');


                                                // ---------------------------------------------
                                                // Salva no banco
                                                // ---------------------------------------------
                                                $sql = $pdo->prepare("
                                                    INSERT INTO tbpdf_assinado
                                                    (IdColaborador, NomeOriginal, NomeArquivo, AssinaturaBase64, TimestampAssinatura, Xpos, Ypos, urlValidacao)
                                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                                                ");

                                                $urlValidacao = $_SESSION['BASE_URL'] . "/app/assinatura/verPDF.php?code=" . $codigoBase;

                                                $sql->execute([
                                                    $idColab,
                                                    $nomeOriginal,
                                                    $nomeNovoArquivo,
                                                    $codigoBase,
                                                    $timestamp,
                                                    $xPos,
                                                    $yPos,
                                                    $urlValidacao
                                                ]);

                                                $msg = "
                                <div class='alert alert-success'>
                                    PDF assinado com sucesso!<br>
                                    <a href='{$urlValidacao}' target='_blank'>
                                        Clique aqui para validar o documento
                                    </a>
                                </div>
                            ";
                                            } catch (Exception $e) {
                                                $msg = "<div class='alert alert-danger'>Erro ao processar PDF: {$e->getMessage()}</div>";
                                            }
                                        }
                                    } else {
                                        $msg = "<div class='alert alert-danger'>Erro ao mover o arquivo enviado.</div>";
                                    }
                                }
                            }
                        } else {
                            $msg = "<div class='alert alert-danger'>Erro no upload.</div>";
                        }
                    }

                    ?>

                    <div class="container" style="padding: 20px;">

                        <h2>Assinar Documento PDF</h2>
                        <p>Envie um PDF (máx. 5MB) e escolha a posição da assinatura.</p>

                        <?= $msg ?>

                        <form method="POST" enctype="multipart/form-data">

                            <div class="form-group">
                                <label>Arquivo PDF:</label>
                                <input type="file" name="pdf" class="form-control" accept="application/pdf" required>
                            </div>

                            <div class="form-group">
                                <label>Posição X:</label>
                                <input type="number" name="xpos" class="form-control" value="30" required>
                            </div>

                            <div class="form-group">
                                <label>Posição Y:</label>
                                <input type="number" name="ypos" class="form-control" value="250" required>
                            </div>

                            <button type="submit" name="enviar" class="btn btn-success mt-3">
                                Assinar Documento
                            </button>
                        </form>

                    </div>

            </main>

            <footer class="footer">
                <?php require_once $_SESSION['BASE_PATH'] . '/template/footer.php'; ?>
            </footer>

        </div>
    </div>
</body>

</html>