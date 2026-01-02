<?php
session_set_cookie_params(['httponly' => true]);
session_start();
session_regenerate_id(true);
date_default_timezone_set('America/Sao_Paulo');

// Verifica se as variáveis de sessão BASE_PATH e BASE_URL estão definidas
if (!isset($_SESSION['BASE_PATH']) || !isset($_SESSION['BASE_URL'])) {
    $redirect_url = urlencode($_SERVER['REQUEST_URI']);
    header("Location:" . dirname($_SERVER['SERVER_NAME']) . "/../../login.php?erro=Ocorreu%20um%20erro!%20Talvez%20você%20tenha%20perdido%20sua%20última%20ação.%20Verifique.");
    exit();
}

// Função para redimensionar a imagem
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
            return false;
    }

    $ratio = min($larguraMax / $larguraOriginal, $alturaMax / $alturaOriginal);
    $novaLargura = $larguraOriginal * $ratio;
    $novaAltura = $alturaOriginal * $ratio;

    $imagemRedimensionada = imagecreatetruecolor($novaLargura, $novaAltura);
    imagecopyresampled(
        $imagemRedimensionada,
        $imagemOriginal,
        0,
        0,
        0,
        0,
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

require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php';

// Atribuindo valores do $_POST (incluindo os novos campos adicionados à tabela)
$campos = [
    'fotoString',
    'IdUsuario',
    'Nome',
    'Colaborador',
    'Apelido',
    'Nascimento',
    'SexoBio',
    'CPF',
    'Identidade',
    'NIS',
    'Endereco',
    'Bairro',
    'Cidade',
    'UF',
    'WhatsApp',
    'Telefone',
    'Email',
    'Escolaridade',
    'EstadoCivil',
    'Profissao',
    'NomeResp1',
    'Parentesco',
    'CpfResp1',
    'WhatsAppResp1',
    'TelefoneResp1',
    'NomeResp2',
    'Obs',
    'NumPessoasReside',
    'ComQuemMora',
    'DependentesResponsabilidade',
    'ParticipaProgramaSocial',
    'RendaMensal',
    'RendaFamiliar',
    'BenefOutroProjeto',
    'SituacaoMoradia',
    'TipoConstrucao',
    'AbastecimentoAgua',
    'EsgotamentoSanitario',
    'PossuiRedeEletrica',
    'PossuiIluminacaoPublica',
    'TransporteUtilizado',
    'TemCuidador',
    'NomeContatoCuidador',
    'AcompanhamentoMedico',
    'MotivoAcompanhamento',
    'UsoMedicamentos',
    'QuaisMedicamentos',
    'DoencaCronica',
    'CirurgiaRealizada',
    'QualCirurgiaQuando',
    'LimitacoesLocomocao',
    'TratamentoFisioterapia',
    'MotivoFisioterapia',
    'PraticaAtividadeFisica',
    'TipoFrequenciaAtividade',
    'RecomendacaoEsforcoFisico',
    'Fumante',
    'TempoFumante',
    'BebidaAlcoolica',
    'FrequenciaAlcool',
    'HistoricoFamiliarDoencas',
    'AlergiaMedicamento',
    'QuaisAlergias',
    'ObsSaude'
];
foreach ($campos as $campo) {
    $$campo = $_POST[$campo] ?? null;
}


// ========== CONVERSÃO DE CAMPOS BOOLEANOS ==========
$booleanFields = [
    'PossuiRedeEletrica',
    'PossuiIluminacaoPublica',
    'TemCuidador',
    'AcompanhamentoMedico',
    'UsoMedicamentos',
    'CirurgiaRealizada',
    'TratamentoFisioterapia',
    'PraticaAtividadeFisica',
    'RecomendacaoEsforcoFisico',
    'Fumante',
    'BebidaAlcoolica',
    'AlergiaMedicamento'
];

// Converter strings vazias para NULL (exceto campos booleanos)
foreach ($campos as $campo) {
    if (!in_array($campo, $booleanFields)) {
        if ($$campo === "") {
            $$campo = null;
        }
    }
}


foreach ($booleanFields as $field) {
    // Verifica se o campo foi enviado E se não é uma string vazia
    if (isset($_POST[$field]) && $_POST[$field] !== '') {
        $$field = $_POST[$field] === "1" ? 1 : 0;
    } else {
        // Se não foi enviado OU se era uma string vazia, define como NULL
        $$field = null;
    }
}


$IdColaboradorAlt = isset($_POST['Colaborador']) ? intval($_POST['Colaborador']) : null;
$TimeAlterado = date('d-m-Y H:i:s');
$interessesSelecionados = isset($_POST['projetos']) ? array_map('intval', $_POST['projetos']) : [];
$sqlInteresses = "SELECT IdProjeto FROM tbProjeto";
$resultadoInteresses = $pdo->query($sqlInteresses);

$nome_arquivo = $fotoString;
if (isset($_FILES['foto'])) {
    $foto = $_FILES['foto'];
    if ($foto !== null) {
        preg_match("/\.(png|jpg|jpeg){1}$/i", $foto["name"], $ext);
        if ($ext == true) {
            $nome_arquivo = md5(uniqid(time())) . "." . $ext[1];
            $caminho_arquivo = $_SESSION['BASE_PATH'] . "/assets/img/fotos/" . $nome_arquivo;
            move_uploaded_file($foto['tmp_name'], $caminho_arquivo);
        }
    }
}

$sql = "UPDATE `tbAluno` SET Foto=?, Nome=?, Apelido=?, SexoBio=?, Nascimento=?, CPF=?, Identidade=?, NomeResp1=?, Parentesco=?, CpfResp1=?, TelefoneResp1=?, WhatsAppResp1=?, NomeResp2=?, NIS=?, Endereco=?, Bairro=?, Cidade=?, UF=?, Telefone=?, WhatsApp=?, Email=?, Escolaridade=?, Profissao=?, EstadoCivil=?, Obs=?, IdColaboradorAlt=?, TimeAlterado=?, NumPessoasReside=?, ComQuemMora=?, DependentesResponsabilidade=?, ParticipaProgramaSocial=?, RendaMensal=?, RendaFamiliar=?, BenefOutroProjeto=?, SituacaoMoradia=?, TipoConstrucao=?, AbastecimentoAgua=?, EsgotamentoSanitario=?, PossuiRedeEletrica=?, PossuiIluminacaoPublica=?, TransporteUtilizado=?, TemCuidador=?, NomeContatoCuidador=?, AcompanhamentoMedico=?, MotivoAcompanhamento=?, UsoMedicamentos=?, QuaisMedicamentos=?, DoencaCronica=?, CirurgiaRealizada=?, QualCirurgiaQuando=?, LimitacoesLocomocao=?, TratamentoFisioterapia=?, MotivoFisioterapia=?, PraticaAtividadeFisica=?, TipoFrequenciaAtividade=?, RecomendacaoEsforcoFisico=?, Fumante=?, TempoFumante=?, BebidaAlcoolica=?, FrequenciaAlcool=?, HistoricoFamiliarDoencas=?, AlergiaMedicamento=?, QuaisAlergias=?, ObsSaude=? WHERE IdUsuario = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    $nome_arquivo,
    $Nome,
    $Apelido,
    $SexoBio,
    $Nascimento,
    $CPF,
    $Identidade,
    $NomeResp1,
    $Parentesco,
    $CpfResp1,
    $TelefoneResp1,
    $WhatsAppResp1,
    $NomeResp2,
    $NIS,
    $Endereco,
    $Bairro,
    $Cidade,
    $UF,
    $Telefone,
    $WhatsApp,
    $Email,
    $Escolaridade,
    $Profissao,
    $EstadoCivil,
    $Obs,
    $IdColaboradorAlt,
    $TimeAlterado,
    $NumPessoasReside,
    $ComQuemMora,
    $DependentesResponsabilidade,
    $ParticipaProgramaSocial,
    $RendaMensal,
    $RendaFamiliar,
    $BenefOutroProjeto,
    $SituacaoMoradia,
    $TipoConstrucao,
    $AbastecimentoAgua,
    $EsgotamentoSanitario,
    $PossuiRedeEletrica,
    $PossuiIluminacaoPublica,
    $TransporteUtilizado,
    $TemCuidador,
    $NomeContatoCuidador,
    $AcompanhamentoMedico,
    $MotivoAcompanhamento,
    $UsoMedicamentos,
    $QuaisMedicamentos,
    $DoencaCronica,
    $CirurgiaRealizada,
    $QualCirurgiaQuando,
    $LimitacoesLocomocao,
    $TratamentoFisioterapia,
    $MotivoFisioterapia,
    $PraticaAtividadeFisica,
    $TipoFrequenciaAtividade,
    $RecomendacaoEsforcoFisico,
    $Fumante,
    $TempoFumante,
    $BebidaAlcoolica,
    $FrequenciaAlcool,
    $HistoricoFamiliarDoencas,
    $AlergiaMedicamento,
    $QuaisAlergias,
    $ObsSaude,
    $IdUsuario
]);

//$sucessoGeral = ($stmt->rowCount() > 0) ? 1 : 0;
$sucessoGeral = $stmt->errorCode() == "00000" ? 1 : 0;
if (!$sucessoGeral) {
    $erro = $stmt->errorInfo();
    var_dump($erro);
    exit;
}

if ($sucessoGeral > 0) {
    $resultado = "Beneficiário%20atualizado%20com%20sucesso";
    header("Location: listagemSBenef.php?msg='$resultado'");
} else {
    $resultado = "Erro%20ao%20atualizar%20registro.%20Verifique%20os%20dados.";
    header("Location: listagemSBenef.php?erro='$resultado'");
}
