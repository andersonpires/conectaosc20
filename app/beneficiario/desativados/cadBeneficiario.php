<?php
session_set_cookie_params(['httponly' => true]);
session_start();
session_regenerate_id(true);
date_default_timezone_set('America/Sao_Paulo');

// Verifica se as variáveis de sessão BASE_PATH e BASE_URL estão definidas
if (!isset($_SESSION['BASE_PATH']) || !isset($_SESSION['BASE_URL'])) {
    // Salva a URL atual para redirecionar o usuário após o login
    $redirect_url = urlencode($_SERVER['REQUEST_URI']); // Codifica o endereço atual
    header("Location:" . dirname($_SERVER['SERVER_NAME']) . "/../../login.php?erro=Ocorreu%20um%20erro!%20Talvez%20você%20tenha%20perdido%20sua%20última%20ação.%20Verifique."); // Redireciona para o login com o endereço de volta via GET
    exit(); // Garante que o código abaixo não será executado
}
require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php'; // Arquivo de conexão PDO

// Função para redimensionar imagem
function redimensionarImagem($caminhoTemp, $novoCaminho, $larguraMax, $alturaMax, $qualidade)
{
    list($larguraOriginal, $alturaOriginal, $tipoImagem) = getimagesize($caminhoTemp);

    switch ($tipoImagem) {
        case IMAGETYPE_JPEG:
            $imagemOriginal = imagecreatefromjpeg($caminhoTemp);
            break;
        case IMAGETYPE_PNG:
            $imagemOriginal = imagecreatefrompng($caminhoTemp);
            break;
        case IMAGETYPE_GIF:
            $imagemOriginal = imagecreatefromgif($caminhoTemp);
            break;
        default:
            return false; // Tipo não suportado
    }

    $ratio = min($larguraMax / $larguraOriginal, $alturaMax / $alturaOriginal);
    $novaLargura = $larguraOriginal * $ratio;
    $novaAltura = $alturaOriginal * $ratio;

    $imagemRedimensionada = imagecreatetruecolor($novaLargura, $novaAltura);
    imagecopyresampled(
        $imagemRedimensionada,
        $imagemOriginal,
        0, 0, 0, 0,
        $novaLargura,
        $novaAltura,
        $larguraOriginal,
        $alturaOriginal
    );

    switch ($tipoImagem) {
        case IMAGETYPE_JPEG:
            imagejpeg($imagemRedimensionada, $novoCaminho, $qualidade);
            break;
        case IMAGETYPE_PNG:
            imagepng($imagemRedimensionada, $novoCaminho, 9 - ($qualidade / 10));
            break;
        case IMAGETYPE_GIF:
            imagegif($imagemRedimensionada, $novoCaminho);
            break;
    }

    imagedestroy($imagemOriginal);
    imagedestroy($imagemRedimensionada);

    return true;
}

// Atribuindo valores do $_POST
$Nome             = $_POST['Nome'] ?? null;
$IdColaboradorEnt = isset($_POST['Colaborador']) ? intval($_POST['Colaborador']) : null;
$Apelido          = $_POST['Apelido'] ?? null;
$Nascimento       = $_POST['Nascimento'] ?? null;
$SexoBio          = $_POST['SexoBio'] ?? null;
$CPF              = $_POST['CPF'] ?? null;
$Identidade       = $_POST['Identidade'] ?? null;
$NIS              = $_POST['NIS'] ?? null;
$Endereco         = $_POST['Endereco'] ?? null;
$Bairro           = $_POST['Bairro'] ?? null;
$Cidade           = $_POST['Cidade'] ?? null;
$UF               = $_POST['UF'] ?? null;
$WhatsApp         = $_POST['WhatsApp'] ?? null;
$Telefone         = $_POST['Telefone'] ?? null;
$Email            = $_POST['E-mail'] ?? null;
$Escolaridade     = $_POST['Escolaridade'] ?? null;
$EstadoCivil      = $_POST['EstadoCivil'] ?? null;
$Profissao        = $_POST['Profissao'] ?? null;
$NomeResp1        = $_POST['NomeResp1'] ?? null;
$Parentesco       = ($NomeResp1 === null) ? null : ($_POST['Parentesco'] ?? null);
$CpfResp1         = $_POST['CpfResp1'] ?? null;
$WhatsAppResp1    = $_POST['WhatsAppResp1'] ?? null;
$TelefoneResp1    = $_POST['TelefoneResp1'] ?? null;
$NomeResp2        = $_POST['NomeResp2'] ?? null;
$Obs              = $_POST['Obs'] ?? null;
$TimeEntrada      = date('d-m-Y H:i:s');

// DADOS ECONÔMICOS E SOCIOASSISTENCIAIS
$NumPessoasReside           = $_POST['NumPessoasReside'] ?? null;
$ComQuemMora                = $_POST['ComQuemMora'] ?? null;
$DependentesResponsabilidade= $_POST['DependentesResponsabilidade'] ?? null;
$ParticipaProgramaSocial    = $_POST['ParticipaProgramaSocial'] ?? null;
$RendaMensal                = $_POST['RendaMensal'] ?? null;
$RendaFamiliar              = $_POST['RendaFamiliar'] ?? null;
$BenefOutroProjeto          = $_POST['BenefOutroProjeto'] ?? null;
$SituacaoMoradia            = $_POST['SituacaoMoradia'] ?? null;
$TipoConstrucao             = $_POST['TipoConstrucao'] ?? null;
$AbastecimentoAgua          = $_POST['AbastecimentoAgua'] ?? null;
$EsgotamentoSanitario       = $_POST['EsgotamentoSanitario'] ?? null;
$PossuiRedeEletrica         = $_POST['PossuiRedeEletrica'] ?? null;
$PossuiIluminacaoPublica    = $_POST['PossuiIluminacaoPublica'] ?? null;
$TransporteUtilizado        = $_POST['TransporteUtilizado'] ?? null;
$TemCuidador                = $_POST['TemCuidador'] ?? null;
$NomeContatoCuidador        = $_POST['NomeContatoCuidador'] ?? null;

// HISTÓRICO MÉDICO
$AcompanhamentoMedico       = $_POST['AcompanhamentoMedico'] ?? null;
$MotivoAcompanhamento       = $_POST['MotivoAcompanhamento'] ?? null;
$UsoMedicamentos            = $_POST['UsoMedicamentos'] ?? null;
$QuaisMedicamentos          = $_POST['QuaisMedicamentos'] ?? null;
$DoencaCronica              = $_POST['DoencaCronica'] ?? null;
$CirurgiaRealizada          = $_POST['CirurgiaRealizada'] ?? null;
$QualCirurgiaQuando         = $_POST['QualCirurgiaQuando'] ?? null;
$LimitacoesLocomocao        = $_POST['LimitacoesLocomocao'] ?? null;
$TratamentoFisioterapia     = $_POST['TratamentoFisioterapia'] ?? null;
$MotivoFisioterapia         = $_POST['MotivoFisioterapia'] ?? null;
$PraticaAtividadeFisica     = $_POST['PraticaAtividadeFisica'] ?? null;
$TipoFrequenciaAtividade    = $_POST['TipoFrequenciaAtividade'] ?? null;
$RecomendacaoEsforcoFisico  = $_POST['RecomendacaoEsforcoFisico'] ?? null;
$Fumante                    = $_POST['Fumante'] ?? null;
$TempoFumante               = $_POST['TempoFumante'] ?? null;
$BebidaAlcoolica            = $_POST['BebidaAlcoolica'] ?? null;
$FrequenciaAlcool           = $_POST['FrequenciaAlcool'] ?? null;
$HistoricoFamiliarDoencas   = $_POST['HistoricoFamiliarDoencas'] ?? null;
$AlergiaMedicamento         = $_POST['AlergiaMedicamento'] ?? null;
$QuaisAlergias              = $_POST['QuaisAlergias'] ?? null;
$ObsSaude                   = $_POST['ObsSaude'] ?? null;


$sqlDuplicidade = "SELECT * FROM tbAluno WHERE Nome = ? AND Nascimento = ?";
$stmtDuplicidade = $pdo->prepare($sqlDuplicidade);
$stmtDuplicidade->execute([
    $Nome, $Nascimento
]);

if ($stmtDuplicidade->rowCount() > 0) {
    $resultado = "Erro:%20beneficiário%20já%20cadastrado!";
    header("Location: formBeneficiario.php?erro='$resultado'");
    exit;
}

// Definindo valores para Foto e Tipo
$nome_arquivo = "padrao.jfif";
if (isset($_FILES['foto'])) {
    $foto = $_FILES['foto'];
    if ($foto !== null) {
        preg_match("/\.(png|jpg|jpeg){1}$/i", $foto["name"], $ext);
        if ($ext) {
            $nome_arquivo = md5(uniqid(time())) . "." . $ext[1];
            // Novo caminho para salvar a imagem no diretório de fotos:
            $destino = $_SESSION['BASE_PATH'] . "/assets/img/fotos/" . $nome_arquivo;
            // Mover o arquivo para o diretório correto
            move_uploaded_file($foto['tmp_name'], $destino);
            // Se necessário, redimensione a imagem (opcional)
            // redimensionarImagem($foto['tmp_name'], $destino, 800, 600, 80);
        }
    }
}
$idTipo = 1;
$Habilitado = 1;

// Inserção do beneficiário utilizando PDO
$sql = "INSERT INTO tbAluno (
    IdTipo, Foto, Nome, Apelido, SexoBio, Nascimento, Cpf, Identidade,
    NomeResp1, Parentesco, CpfResp1, TelefoneResp1, WhatsAppResp1, NomeResp2, NIS,
    Endereco, Bairro, Cidade, UF, Telefone, WhatsApp, Email, Escolaridade, Profissao,
    EstadoCivil, Obs, Habilitado, IdColaboradorEnt, TimeEntrada,

    NumPessoasReside, ComQuemMora, DependentesResponsabilidade, ParticipaProgramaSocial,
    RendaMensal, RendaFamiliar, BenefOutroProjeto, SituacaoMoradia, TipoConstrucao,
    AbastecimentoAgua, EsgotamentoSanitario, PossuiRedeEletrica, PossuiIluminacaoPublica,
    TransporteUtilizado, TemCuidador, NomeContatoCuidador,

    AcompanhamentoMedico, MotivoAcompanhamento, UsoMedicamentos, QuaisMedicamentos,
    DoencaCronica, CirurgiaRealizada, QualCirurgiaQuando, LimitacoesLocomocao,
    TratamentoFisioterapia, MotivoFisioterapia, PraticaAtividadeFisica, TipoFrequenciaAtividade,
    RecomendacaoEsforcoFisico, Fumante, TempoFumante, BebidaAlcoolica, FrequenciaAlcool,
    HistoricoFamiliarDoencas, AlergiaMedicamento, QuaisAlergias, ObsSaude
) 
VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,
        ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    $idTipo, $nome_arquivo, $Nome, $Apelido, $SexoBio, $Nascimento, $CPF, $Identidade,
    $NomeResp1, $Parentesco, $CpfResp1, $TelefoneResp1, $WhatsAppResp1, $NomeResp2, $NIS,
    $Endereco, $Bairro, $Cidade, $UF, $Telefone, $WhatsApp, $Email, $Escolaridade, $Profissao,
    $EstadoCivil, $Obs, $Habilitado, $IdColaboradorEnt, $TimeEntrada,

    $NumPessoasReside, $ComQuemMora, $DependentesResponsabilidade, $ParticipaProgramaSocial,
    $RendaMensal, $RendaFamiliar, $BenefOutroProjeto, $SituacaoMoradia, $TipoConstrucao,
    $AbastecimentoAgua, $EsgotamentoSanitario, $PossuiRedeEletrica, $PossuiIluminacaoPublica,
    $TransporteUtilizado, $TemCuidador, $NomeContatoCuidador,

    $AcompanhamentoMedico, $MotivoAcompanhamento, $UsoMedicamentos, $QuaisMedicamentos,
    $DoencaCronica, $CirurgiaRealizada, $QualCirurgiaQuando, $LimitacoesLocomocao,
    $TratamentoFisioterapia, $MotivoFisioterapia, $PraticaAtividadeFisica, $TipoFrequenciaAtividade,
    $RecomendacaoEsforcoFisico, $Fumante, $TempoFumante, $BebidaAlcoolica, $FrequenciaAlcool,
    $HistoricoFamiliarDoencas, $AlergiaMedicamento, $QuaisAlergias, $ObsSaude,
]);


if ($stmt->rowCount() > 0) {
    $idUsuario = $pdo->lastInsertId();
    // Projetos selecionados (converte para inteiros)
    $projetossSelecionados = isset($_POST['projetos']) ? array_map('intval', $_POST['projetos']) : [];
    
    // Consulta os interesses disponíveis
    $sqlInteresses = "SELECT IdProjeto FROM tbProjeto";
    $stmtInteresses = $pdo->query($sqlInteresses);
    $resultadoInteresses = $stmtInteresses->fetchAll(PDO::FETCH_COLUMN);
    
    // Preparar a inserção/atualização dos interesses
    $sqlInsertInteresse = "INSERT INTO tbInteresse (IdProjeto, IdUsuario, Valor)
                            VALUES (?, ?, ?)
                            ON DUPLICATE KEY UPDATE Valor = VALUES(Valor)";
    $stmtInteresse = $pdo->prepare($sqlInsertInteresse);
    foreach ($resultadoInteresses as $idProjeto) {
        $valor = in_array($idProjeto, $projetossSelecionados) ? 1 : 0;
        $stmtInteresse->execute([$idProjeto, $idUsuario, $valor]);
    }
    $resultado = "Beneficiário%20cadastrado%20com%20sucesso";
    header("Location: formBeneficiario.php?msg='$resultado'");
    exit;
} else {
    $resultado = "Erro%20ao%20cadastrar%20registro.";
    header("Location: formBeneficiario.php?erro='$resultado'");
    exit;
}
?>
<script>
    function viaCEP() {
        var numCep = $("#cep").val();
        var url = "https://viacep.com.br/ws/" + numCep + "/json";
        $.ajax({
            url: url,
            type: "get",
            dataType: "json",
            success: function(dados) {
                console.log(dados);
                $("#uf").val(dados.uf);
                $("#cidade").val(dados.localidade);
                $("#logradouro").val(dados.logradouro);
                $("#bairro").val(dados.bairro);
            }
        });
    }
</script>
<!-- Importação do Jquery Mask -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.12/jquery.mask.min.js"></script>
<script type="text/javascript">
    $("#Telefone, #TelefoneResp1, #WhatsApp, #WhatsAppResp1").mask("(00) 0.0000-0000");
    $("#Nascimento").mask('00/00/0000');
    $('.time').mask('00:00:00');
    $('.date_time').mask('00/00/0000 00:00:00');
    $('.cep').mask('00000-000');
    $('.phone').mask('0000-0000');
    $('.phone_with_ddd').mask('(00) 0000-0000');
    $('.phone_us').mask('(000) 000-0000');
    $('.mixed').mask('AAA 000-S0S');
    $('#CPF').mask('000.000.000-00', { reverse: true });
    $('.cnpj').mask('00.000.000/0000-00', { reverse: true });
    $('.money').mask('000.000.000.000.000,00', { reverse: true });
    $('.money2').mask("#.##0,00", { reverse: true });
    $('.ip_address').mask('0ZZ.0ZZ.0ZZ.0ZZ', { translation: { 'Z': { pattern: /[0-9]/, optional: true } } });
    $('.ip_address').mask('099.099.099.099');
    $('.percent').mask('##0,00%', { reverse: true });
    $('.clear-if-not-match').mask("00/00/0000", { clearIfNotMatch: true });
    $('.placeholder').mask("00/00/0000", { placeholder: "__/__/____" });
    $('.fallback').mask("00r00r0000", { translation: { 'r': { pattern: /[\/]/, fallback: '/' }, placeholder: "__/__/____" } });
    $('.selectonfocus').mask("00/00/0000", { selectOnFocus: true });
</script>
<script type="text/javascript">
    $("#CPF").keydown(function() {
        try { $("#CPF").unmask(); } catch (e) {}
        var tamanho = $("#CPF").val().length;
        if (tamanho < 11) { $("#CPF").mask("999.999.999-99"); }
        else { $("#CPF").mask("99.999.999/9999-99"); }
        var elem = this;
        setTimeout(function() { elem.selectionStart = elem.selectionEnd = 10000; }, 0);
        var currentValue = $(this).val();
        $(this).val('');
        $(this).val(currentValue);
    });
</script>
<script type="text/javascript">
    $("#CpfResp1").keydown(function() {
        try { $("#CpfResp1").unmask(); } catch (e) {}
        var tamanho = $("#CpfResp1").val().length;
        if (tamanho < 11) { $("#CpfResp1").mask("999.999.999-99"); }
        else { $("#CpfResp1").mask("99.999.999/9999-99"); }
        var elem = this;
        setTimeout(function() { elem.selectionStart = elem.selectionEnd = 10000; }, 0);
        var currentValue = $(this).val();
        $(this).val('');
        $(this).val(currentValue);
    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        $("#Nascimento").mask('00/00/0000');
    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        $("#Nascimento").on("input", function() {
            const dataNascimento = $(this).val();
            if (dataNascimento.length === 10) {
                const idade = calcularIdade(dataNascimento);
                if (!isNaN(idade)) {
                    let mensagem = "Adulto";
                    let bgColor = "#000";
                    let textColor = "#ffffff";
                    if (idade < 18) { mensagem = "Menor de 18"; bgColor = "#5CBBF2"; }
                    else if (idade >= 60) { mensagem = "60+"; bgColor = "#A15CF2"; }
                    $(this).attr("data-bs-toggle", "tooltip")
                        .attr("data-bs-placement", "top")
                        .attr("title", mensagem)
                        .tooltip("show");
                    $(".tooltip-inner").css({ "background-color": bgColor, "color": textColor });
                    $(".tooltip-arrow::before").css("background-color", bgColor);
                    setTimeout(() => { $(this).tooltip("dispose"); }, 3000);
                }
            }
        });
    });
</script>
<script>
    const uploadImage = document.getElementById('uploadImage');
    const preview = document.getElementById('preview');
    const cropControls = document.getElementById('cropControls');
    const previewContainer = document.getElementById('previewContainer');
    let cropper;
    uploadImage.addEventListener('change', (event) => {
        const file = event.target.files[0];
        if (file && ['image/jpeg', 'image/png', 'image/jpg'].includes(file.type)) {
            const reader = new FileReader();
            reader.onload = (e) => {
                preview.src = e.target.result;
                preview.style.display = 'block';
                previewContainer.style.display = 'block';
                cropControls.style.display = 'block';
                if (cropper) cropper.destroy();
                cropper = new Cropper(preview, {
                    aspectRatio: 1,
                    viewMode: 1,
                    ready() { saveCroppedImage(); },
                    crop() { saveCroppedImage(); }
                });
            };
            reader.readAsDataURL(file);
        } else {
            alert("Por favor, envie apenas imagens no formato JPEG, JPG ou PNG.");
            uploadImage.value = '';
        }
    });
    document.getElementById('rotateLeft').addEventListener('click', () => { if (cropper) cropper.rotate(-90); });
    document.getElementById('rotateRight').addEventListener('click', () => { if (cropper) cropper.rotate(90); });
    document.getElementById('flipHorizontal').addEventListener('click', () => { if (cropper) cropper.scaleX(cropper.getData().scaleX === 1 ? -1 : 1); });
    document.getElementById('flipVertical').addEventListener('click', () => { if (cropper) cropper.scaleY(cropper.getData().scaleY === 1 ? -1 : 1); });
    function saveCroppedImage() {
        if (cropper) {
            cropper.getCroppedCanvas().toBlob((blob) => {
                const file = new File([blob], "foto-ajustada.jpg", { type: "image/jpeg" });
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(file);
                uploadImage.files = dataTransfer.files;
            }, "image/jpeg");
        }
    }
</script>
<script>
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewContainer = document.getElementById('imagePreviewContainer');
                const previewImage = document.getElementById('imagePreview');
                previewImage.src = e.target.result;
                previewContainer.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    }
</script>
<script>
    document.getElementById('submitButton').addEventListener('click', function() {
        const submitButton = document.getElementById('submitButton');
        const form = document.getElementById('formulario');
        submitButton.innerHTML = `
        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
        Aguarde...
    `;
        submitButton.disabled = true;
        form.submit();
    });
</script>
