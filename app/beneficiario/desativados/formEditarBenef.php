<?php
session_set_cookie_params(['httponly' => true]);
ini_set('session.gc_maxlifetime', 86400); // 24 horas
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
require_once $_SESSION['BASE_PATH'] . '/checa-token.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <?php require_once $_SESSION['BASE_PATH'] . '/template/header.php'; ?>
    <style>
        .img-cover {
            object-fit: cover;
            object-position: center;
        }

        .checkbox-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            /* Espaçamento entre checkboxes */
            justify-content: center;
            /* Centraliza horizontalmente */
            align-items: center;
            /* Centraliza verticalmente */
            margin: 20px;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 10px;
            /* Espaço entre o checkbox e o texto */
        }

        .checkbox-item input {
            transform: scale(1.2);
            /* Aumenta o tamanho do checkbox */
        }
    </style>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
</head>

<!-- Carrega jQuery de fontes externas -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="//code.jquery.com/jquery-3.2.1.min.js"></script>

<body>
    <div class="wrapper">
        <?php require_once $_SESSION['BASE_PATH'] . '/template/menu.php'; ?>

        <div class="main">
            <?php require_once $_SESSION['BASE_PATH'] . '/template/topo.php'; ?>

            <main class="content">
                <div class="container-fluid p-0">

                    <h1 class="h3 mb-3">Beneficiários</h1>
                    <?php
                    // Conecta ao banco via PDO
                    require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php';

                    // Seleciona os dados do beneficiário para edição  
                    // Obtém o ID do usuário enviado via POST
                    $Id = $_POST['IdUsuario'];

                    // Utiliza prepared statement para evitar SQL Injection
                    $sql = "SELECT * FROM tbAluno WHERE IdUsuario = ?";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$Id]);

                    // Armazena os dados do beneficiário (supondo que haja somente um registro)
                    $dados = $stmt->fetch(PDO::FETCH_ASSOC);

                    if ($dados) {

                        $IdUsuario                  = $dados['IdUsuario'];

                        $IdTipo                     = $dados['IdTipo'] ?? "";
                        $Foto                       = $dados['Foto'] ?? "";
                        $Nome                       = $dados['Nome'] ?? "";
                        $Apelido                    = $dados['Apelido'] ?? "";
                        $SexoBio                    = $dados['SexoBio'] ?? "";
                        $Nascimento                 = $dados['Nascimento'] ?? "";
                        $CPF                        = $dados['CPF'] ?? "";
                        $Identidade                 = $dados['Identidade'] ?? "";

                        // Responsáveis
                        $NomeResp1                  = $dados['NomeResp1'] ?? "";
                        $Parentesco                 = $dados['Parentesco'] ?? "";
                        $CpfResp1                   = $dados['CpfResp1'] ?? "";
                        $TelefoneResp1              = $dados['TelefoneResp1'] ?? "";
                        $WhatsAppResp1              = $dados['WhatsAppResp1'] ?? "";
                        $NomeResp2                  = $dados['NomeResp2'] ?? "";

                        // Dados pessoais e contato
                        $NIS                        = $dados['NIS'] ?? "";
                        $Endereco                   = $dados['Endereco'] ?? "";
                        $Bairro                     = $dados['Bairro'] ?? "";
                        $Cidade                     = $dados['Cidade'] ?? "";
                        $UF                         = $dados['UF'] ?? "";
                        $Telefone                   = $dados['Telefone'] ?? "";
                        $WhatsApp                   = $dados['WhatsApp'] ?? "";
                        $Email                      = $dados['Email'] ?? "";
                        $Escolaridade               = $dados['Escolaridade'] ?? "";
                        $Profissao                  = $dados['Profissao'] ?? "";
                        $EstadoCivil                = $dados['EstadoCivil'] ?? "";

                        // Observações gerais
                        $Obs                        = $dados['Obs'] ?? "";

                        // Dados socioeconômicos
                        $NumPessoasReside           = $dados['NumPessoasReside'] ?? "";
                        $ComQuemMora                = $dados['ComQuemMora'] ?? "";
                        $DependentesResponsabilidade = $dados['DependentesResponsabilidade'] ?? "";
                        $ParticipaProgramaSocial    = $dados['ParticipaProgramaSocial'] ?? "";
                        $RendaMensal                = $dados['RendaMensal'] ?? "";
                        $RendaFamiliar              = $dados['RendaFamiliar'] ?? "";
                        $BenefOutroProjeto          = $dados['BenefOutroProjeto'] ?? "";
                        $SituacaoMoradia            = $dados['SituacaoMoradia'] ?? "";
                        $TipoConstrucao             = $dados['TipoConstrucao'] ?? "";
                        $AbastecimentoAgua          = $dados['AbastecimentoAgua'] ?? "";
                        $EsgotamentoSanitario       = $dados['EsgotamentoSanitario'] ?? "";
                        $PossuiRedeEletrica         = $dados['PossuiRedeEletrica'] ?? "";
                        $PossuiIluminacaoPublica    = $dados['PossuiIluminacaoPublica'] ?? "";
                        $TransporteUtilizado        = $dados['TransporteUtilizado'] ?? "";
                        $TemCuidador                = $dados['TemCuidador'] ?? "";
                        $NomeContatoCuidador        = $dados['NomeContatoCuidador'] ?? "";

                        // Histórico Médico
                        $AcompanhamentoMedico       = $dados['AcompanhamentoMedico'] ?? "";
                        $MotivoAcompanhamento       = $dados['MotivoAcompanhamento'] ?? "";
                        $UsoMedicamentos            = $dados['UsoMedicamentos'] ?? "";
                        $QuaisMedicamentos          = $dados['QuaisMedicamentos'] ?? "";
                        $DoencaCronica              = $dados['DoencaCronica'] ?? "";
                        $CirurgiaRealizada          = $dados['CirurgiaRealizada'] ?? "";
                        $QualCirurgiaQuando         = $dados['QualCirurgiaQuando'] ?? "";
                        $LimitacoesLocomocao        = $dados['LimitacoesLocomocao'] ?? "";
                        $TratamentoFisioterapia     = $dados['TratamentoFisioterapia'] ?? "";
                        $MotivoFisioterapia         = $dados['MotivoFisioterapia'] ?? "";
                        $PraticaAtividadeFisica     = $dados['PraticaAtividadeFisica'] ?? "";
                        $TipoFrequenciaAtividade    = $dados['TipoFrequenciaAtividade'] ?? "";
                        $RecomendacaoEsforcoFisico  = $dados['RecomendacaoEsforcoFisico'] ?? "";
                        $Fumante                    = $dados['Fumante'] ?? "";
                        $TempoFumante               = $dados['TempoFumante'] ?? "";
                        $BebidaAlcoolica            = $dados['BebidaAlcoolica'] ?? "";
                        $FrequenciaAlcool           = $dados['FrequenciaAlcool'] ?? "";
                        $HistoricoFamiliarDoencas   = $dados['HistoricoFamiliarDoencas'] ?? "";
                        $AlergiaMedicamento         = $dados['AlergiaMedicamento'] ?? "";
                        $QuaisAlergias              = $dados['QuaisAlergias'] ?? "";
                        $ObsSaude                   = $dados['ObsSaude'] ?? "";
                    }


                    // Buscar os interesses marcados pelo usuário
                    $sqlInteresses = "SELECT IdProjeto FROM tbInteresse WHERE IdUsuario = ? AND Valor = 1";
                    $stmtInteresses = $pdo->prepare($sqlInteresses);
                    $stmtInteresses->execute([$IdUsuario]);
                    // Obtém somente os valores da coluna IdProjeto
                    $interessesMarcados = $stmtInteresses->fetchAll(PDO::FETCH_COLUMN);
                    ?>

                    <form action="alteraBeneficiario.php" id="formulario" enctype="multipart/form-data" method="post">
                        <h1 class="h3 mb-3">DADOS DE INSCRIÇÃO</h1>
                        <div class="col-11">
                            <div class="card shadow-lg">
                                <div class="card-body">
                                    <h5>OBRIGATÓRIOS</h5>
                                    <hr class="close-hr">
                                    <div class="row mb-3">
                                        <div class="mb-3 col-8">
                                            <label for="Nome" class="form-label">Nome*</label>
                                            <input type="text" value="<?php echo $Nome ?>" class="form-control" id="Nome" name="Nome" required autocomplete="off">
                                            <input type="hidden" name="Colaborador" value="<?php echo $_SESSION['Cod'] ?>">
                                        </div>
                                        <div class="mb-3 col-4">
                                            <label for="Apelido" class="form-label">Apelido</label>
                                            <input type="text" value="<?php echo $Apelido ?>" class="form-control" id="Apelido" name="Apelido" autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <label for="Nascimento" class="form-label">Nascimento*</label>
                                            <input type="text" value="<?php echo $Nascimento ?>" class="form-control" id="Nascimento" name="Nascimento" required autocomplete="off">
                                        </div>
                                        <div class="col-6">
                                            <label for="SexoBio" class="form-label">Sexo</label>
                                            <select class="form-select" aria-label="Selecione" id="SexoBio" name="SexoBio">
                                                <option value="<?php echo $SexoBio ?>" selected><?php echo $SexoBio ?></option>
                                                <option value="Feminino">Feminino</option>
                                                <option value="Masculino">Masculino</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="Endereco" class="form-label">Endereço*</label>
                                        <input type="text" value="<?php echo $Endereco ?>" class="form-control" id="Endereco" name="Endereco" required autocomplete="off">
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-5">
                                            <label for="Bairro" class="form-label">Bairro*</label>
                                            <input type="text" value="<?php echo $Bairro ?>" class="form-control" id="Bairro" name="Bairro" required autocomplete="off">
                                        </div>
                                        <div class="col-4">
                                            <label for="Cidade" class="form-label">Cidade*</label>
                                            <input type="text" value="<?php echo $Cidade ?>" class="form-control" id="Cidade" name="Cidade" required autocomplete="off">
                                        </div>
                                        <div class="col-3">
                                            <label for="UF" class="form-label">UF*</label>
                                            <select class="form-select" aria-label="Selecione o Estado" id="UF" name="UF">
                                                <option value="<?php echo $UF ?>" selected><?php echo $UF ?></option>
                                                <!-- Outras opções de UF -->
                                                <option value="AC">AC</option>
                                                <option value="AL">AL</option>
                                                <option value="AP">AP</option>
                                                <option value="AM">AM</option>
                                                <option value="BA">BA</option>
                                                <option value="CE">CE</option>
                                                <option value="DF">DF</option>
                                                <option value="ES">ES</option>
                                                <option value="GO">GO</option>
                                                <option value="MA">MA</option>
                                                <option value="MT">MT</option>
                                                <option value="MS">MS</option>
                                                <option value="MG">MG</option>
                                                <option value="PA">PA</option>
                                                <option value="PB">PB</option>
                                                <option value="PR">PR</option>
                                                <option value="PE">PE</option>
                                                <option value="PI">PI</option>
                                                <option value="RJ">RJ</option>
                                                <option value="RN">RN</option>
                                                <option value="RS">RS</option>
                                                <option value="RO">RO</option>
                                                <option value="RR">RR</option>
                                                <option value="SC">SC</option>
                                                <option value="SP">SP</option>
                                                <option value="SE">SE</option>
                                                <option value="TO">TO</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <label for="WhatsApp" class="form-label">WhatsApp</label>
                                            <input type="text" value="<?php echo $WhatsApp ?>" class="form-control" id="WhatsApp" name="WhatsApp" autocomplete="off">
                                        </div>
                                        <div class="col-6">
                                            <label for="Telefone" class="form-label">Telefone</label>
                                            <input type="text" value="<?php echo $Telefone ?>" class="form-control" id="Telefone" name="Telefone" autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <br>
                                        <img src="<?php echo $_SESSION['BASE_URL'] ?>/assets/img/fotos/<?php echo $Foto ?>" class="rounded-circle img-cover" width="100px" height="100px" id="currentPhoto">
                                        <br>
                                        <label for="uploadImage" class="form-label">Foto beneficiário</label>
                                        <input class="form-control mb-3" type="file" name="foto" id="uploadImage" accept=".jpeg, .jpg, .png">
                                        <input type="hidden" name="IdUsuario" value="<?php echo $IdUsuario; ?>">
                                        <input type="hidden" name="fotoString" value="<?php echo $Foto; ?>">
                                        <div id="previewContainer" style="display: none; margin-top: 10px;">
                                            <img id="preview" style="width: 300px; height: 300px; margin-top: 10px;">
                                            <div id="cropControls" style="display: none; margin-top: 10px;">
                                                <button type="button" id="rotateLeft">Girar Esquerda</button>
                                                <button type="button" id="rotateRight">Girar Direita</button>
                                                <button type="button" id="flipHorizontal">Inverter Horizontal</button>
                                                <button type="button" id="flipVertical">Inverter Vertical</button>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                    // Conecta via PDO
                                    require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php';
                                    // Seleciona os projetos
                                    $sql = "SELECT * FROM tbProjeto";
                                    $busca = $pdo->query($sql);
                                    ?>
                                    <br>
                                    <div class="text-center mb3">
                                        <p class="text-center">SE É INSCRIÇÃO, SELECIONE OS INTERESSES:</p>
                                    </div>
                                    <div class="checkbox-container">
                                        <?php
                                        // Reexecuta a query (ou reutilize $busca, se já estiver disponível)
                                        $sql = "SELECT * FROM tbProjeto";
                                        $busca = $pdo->query($sql);
                                        while ($dados = $busca->fetch(PDO::FETCH_ASSOC)) {
                                            $nomeProjeto = htmlspecialchars($dados['NomeProjeto'], ENT_QUOTES, 'UTF-8');
                                            $IdProjeto = $dados['IdProjeto'];
                                            // Verifica se o interesse está marcado (o array $interessesMarcados foi obtido anteriormente)
                                            $checked = in_array($IdProjeto, $interessesMarcados) ? "checked" : "";
                                            echo '<div class="checkbox-item">';
                                            echo '<input type="checkbox" name="projetos[]" value="' . $IdProjeto . '" id="' . $IdProjeto . '" ' . $checked . '>';
                                            echo '<label for="' . $IdProjeto . '">' . $nomeProjeto . '</label>';
                                            echo '</div>';
                                        }
                                        ?>
                                    </div>
                                    <br>
                                    <div style="text-align: right;">
                                        <button type="button" id="submitButton" class="btn btn-primary">
                                            Salvar alterações
                                        </button>
                                    </div>
                                    <br><br>
                                </div>
                            </div>
                        </div>

                        <!-- DADOS ECONÔMICOS E SOCIOASSISTENCIAIS -->
                        <br>
                        <h1 class="h3 mb-3">DADOS ECONÔMICOS E SOCIOASSISTENCIAIS</h1>
                        <!-- <div class="col-11">
                            <div class="card shadow-lg">
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">Nº de pessoas na residência</label>
                                            <input type="number" name="NumPessoasReside" class="form-control" value="<?php echo htmlspecialchars($dados['NumPessoasReside'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                        </div>
                                        <div class="col-md-8">
                                            <label class="form-label">Com quem mora</label>
                                            <select name="ComQuemMora" class="form-select">
                                                <?php $arr = ["", "Sozinho", "Família nuclear", "Parentes", "Outros"];
                                                foreach ($arr as $a) {
                                                    $sel = (($dados['ComQuemMora'] ?? '') == $a) ? 'selected' : '';
                                                    echo "<option value='$a' $sel>$a</option>";
                                                } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3"><label class="form-label">Dependentes sob responsabilidade</label>
                                        <textarea name="DependentesResponsabilidade" class="form-control"><?php echo htmlspecialchars($dados['DependentesResponsabilidade'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-6"><label class="form-label">Participa de programa social</label>
                                            <input type="text" name="ParticipaProgramaSocial" class="form-control" value="<?php echo htmlspecialchars($dados['ParticipaProgramaSocial'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                        </div>
                                        <div class="col-md-3"><label class="form-label">Renda mensal (R$)</label>
                                            <input type="number" step="0.01" name="RendaMensal" class="form-control" value="<?php echo htmlspecialchars($dados['RendaMensal'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                        </div>
                                        <div class="col-md-3"><label class="form-label">Renda familiar (R$)</label>
                                            <input type="number" step="0.01" name="RendaFamiliar" class="form-control" value="<?php echo htmlspecialchars($dados['RendaFamiliar'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                        </div>
                                    </div>
                                    <div class="mb-3"><label class="form-label">Outros projetos sociais (quais e onde)</label>
                                        <textarea name="BenefOutroProjeto" class="form-control"><?php echo htmlspecialchars($dados['BenefOutroProjeto'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-4"><label class="form-label">Situação de moradia</label>
                                            <?php $m = ["", "Própria", "Alugada", "Cedida", "Ocupação / Invasão", "Outros"]; ?>
                                            <select name="SituacaoMoradia" class="form-select"><?php foreach ($m as $a) {
                                                                                                    $sel = (($dados['SituacaoMoradia'] ?? '') == $a) ? 'selected' : '';
                                                                                                    echo "<option value='$a' $sel>$a</option>";
                                                                                                } ?></select>
                                        </div>
                                        <div class="col-md-4"><label class="form-label">Tipo da construção</label><?php $t = ["", "Alvenaria", "Madeira", "Mista"]; ?>
                                            <select name="TipoConstrucao" class="form-select"><?php foreach ($t as $a) {
                                                                                                    $sel = (($dados['TipoConstrucao'] ?? '') == $a) ? 'selected' : '';
                                                                                                    echo "<option value='$a' $sel>$a</option>";
                                                                                                } ?></select>
                                        </div>
                                        <div class="col-md-4"><label class="form-label">Abastecimento de água</label><?php $ag = ["", "Rede pública", "Poço", "Outro"]; ?>
                                            <select name="AbastecimentoAgua" class="form-select"><?php foreach ($ag as $a) {
                                                                                                        $sel = (($dados['AbastecimentoAgua'] ?? '') == $a) ? 'selected' : '';
                                                                                                        echo "<option value='$a' $sel>$a</option>";
                                                                                                    } ?></select>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-4"><label class="form-label">Esgotamento sanitário</label><?php $e = ["", "Rede pública", "Fossa séptica", "Céu aberto"]; ?>
                                            <select name="EsgotamentoSanitario" class="form-select"><?php foreach ($e as $a) {
                                                                                                        $sel = (($dados['EsgotamentoSanitario'] ?? '') == $a) ? 'selected' : '';
                                                                                                        echo "<option value='$a' $sel>$a</option>";
                                                                                                    } ?></select>
                                        </div>
                                        <div class="col-md-4"><label class="form-label">Rede elétrica?</label><?php $se = ["", "1", "0"]; ?>
                                            <select name="PossuiRedeEletrica" class="form-select"><?php foreach ($se as $a) {
                                                                                                        $sel = (($dados['PossuiRedeEletrica'] ?? '') == $a) ? 'selected' : '';
                                                                                                        echo "<option value='$a' $sel>" . ($a == "1" ? "Sim" : ($a == "0" ? "Não" : "Selecione")) . "</option>";
                                                                                                    } ?></select>
                                        </div>
                                        <div class="col-md-4"><label class="form-label">Iluminação pública?</label>
                                            <select name="PossuiIluminacaoPublica" class="form-select"><?php foreach ($se as $a) {
                                                                                                            $sel = (($dados['PossuiIluminacaoPublica'] ?? '') == $a) ? 'selected' : '';
                                                                                                            echo "<option value='$a' $sel>" . ($a == "1" ? "Sim" : ($a == "0" ? "Não" : "Selecione")) . "</option>";
                                                                                                        } ?></select>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-6"><label class="form-label">Transporte utilizado</label>
                                            <input type="text" name="TransporteUtilizado" class="form-control" value="<?php echo htmlspecialchars($dados['TransporteUtilizado'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                        </div>
                                        <div class="col-md-6"><label class="form-label">Tem cuidador?</label>
                                            <select name="TemCuidador" class="form-select"><?php foreach (["", "1", "0"] as $a) {
                                                                                                $sel = (($dados['TemCuidador'] ?? '') == $a) ? 'selected' : '';
                                                                                                echo "<option value='$a' $sel>" . ($a == "1" ? "Sim" : ($a == "0" ? "Não" : "Selecione")) . "</option>";
                                                                                            } ?></select>
                                            <input type="text" name="NomeContatoCuidador" placeholder="Nome e contato do cuidador" class="form-control mt-2" value="<?php echo htmlspecialchars($dados['NomeContatoCuidador'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                        <div class="col-11">
                            <div class="card shadow-lg">
                                <div class="card-body">

                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">Nº de pessoas na residência</label>
                                            <input type="number" name="NumPessoasReside" class="form-control"
                                                value="<?php echo $NumPessoasReside; ?>">
                                        </div>

                                        <div class="col-md-8">
                                            <label class="form-label">Com quem mora</label>
                                            <select name="ComQuemMora" class="form-select">
                                                <option value="">Selecione</option>
                                                <option value="Sozinho" <?= ($ComQuemMora == "Sozinho" ? "selected" : "") ?>>Sozinho</option>
                                                <option value="Família nuclear" <?= ($ComQuemMora == "Família nuclear" ? "selected" : "") ?>>Família nuclear</option>
                                                <option value="Parentes" <?= ($ComQuemMora == "Parentes" ? "selected" : "") ?>>Parentes</option>
                                                <option value="Outros" <?= ($ComQuemMora == "Outros" ? "selected" : "") ?>>Outros</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Dependentes sob responsabilidade</label>
                                        <textarea name="DependentesResponsabilidade" class="form-control"><?php echo $DependentesResponsabilidade; ?></textarea>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Participa de programa social</label>
                                            <input type="text" name="ParticipaProgramaSocial" class="form-control"
                                                value="<?php echo $ParticipaProgramaSocial; ?>">
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label">Renda mensal (R$)</label>
                                            <input type="number" step="0.01" name="RendaMensal" class="form-control"
                                                value="<?php echo $RendaMensal; ?>">
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label">Renda familiar (R$)</label>
                                            <input type="number" step="0.01" name="RendaFamiliar" class="form-control"
                                                value="<?php echo $RendaFamiliar; ?>">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Outros projetos sociais</label>
                                        <textarea name="BenefOutroProjeto" class="form-control"><?php echo $BenefOutroProjeto; ?></textarea>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">Situação de moradia</label>
                                            <select name="SituacaoMoradia" class="form-select">
                                                <option value="">Selecione</option>
                                                <option value="Própria" <?= ($SituacaoMoradia == "Própria" ? "selected" : "") ?>>Própria</option>
                                                <option value="Alugada" <?= ($SituacaoMoradia == "Alugada" ? "selected" : "") ?>>Alugada</option>
                                                <option value="Cedida" <?= ($SituacaoMoradia == "Cedida" ? "selected" : "") ?>>Cedida</option>
                                                <option value="Ocupação / Invasão" <?= ($SituacaoMoradia == "Ocupação / Invasão" ? "selected" : "") ?>>Ocupação / Invasão</option>
                                                <option value="Outros" <?= ($SituacaoMoradia == "Outros" ? "selected" : "") ?>>Outros</option>
                                            </select>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Tipo da construção</label>
                                            <select name="TipoConstrucao" class="form-select">
                                                <option value="">Selecione</option>
                                                <option value="Alvenaria" <?= ($TipoConstrucao == "Alvenaria" ? "selected" : "") ?>>Alvenaria</option>
                                                <option value="Madeira" <?= ($TipoConstrucao == "Madeira" ? "selected" : "") ?>>Madeira</option>
                                                <option value="Mista" <?= ($TipoConstrucao == "Mista" ? "selected" : "") ?>>Mista</option>
                                            </select>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Abastecimento de água</label>
                                            <select name="AbastecimentoAgua" class="form-select">
                                                <option value="">Selecione</option>
                                                <option value="Rede pública" <?= ($AbastecimentoAgua == "Rede pública" ? "selected" : "") ?>>Rede pública</option>
                                                <option value="Poço" <?= ($AbastecimentoAgua == "Poço" ? "selected" : "") ?>>Poço</option>
                                                <option value="Outro" <?= ($AbastecimentoAgua == "Outro" ? "selected" : "") ?>>Outro</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">Esgotamento sanitário</label>
                                            <select name="EsgotamentoSanitario" class="form-select">
                                                <option value="">Selecione</option>
                                                <option value="Rede pública" <?= ($EsgotamentoSanitario == "Rede pública" ? "selected" : "") ?>>Rede pública</option>
                                                <option value="Fossa séptica" <?= ($EsgotamentoSanitario == "Fossa séptica" ? "selected" : "") ?>>Fossa séptica</option>
                                                <option value="Céu aberto" <?= ($EsgotamentoSanitario == "Céu aberto" ? "selected" : "") ?>>Céu aberto</option>
                                            </select>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Rede elétrica?</label>
                                            <select name="PossuiRedeEletrica" class="form-select">
                                                <option value="">Selecione</option>
                                                <option value="1" <?= ($PossuiRedeEletrica == "1" ? "selected" : "") ?>>Sim</option>
                                                <option value="0" <?= ($PossuiRedeEletrica == "0" ? "selected" : "") ?>>Não</option>
                                            </select>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Iluminação pública?</label>
                                            <select name="PossuiIluminacaoPublica" class="form-select">
                                                <option value="">Selecione</option>
                                                <option value="1" <?= ($PossuiIluminacaoPublica == "1" ? "selected" : "") ?>>Sim</option>
                                                <option value="0" <?= ($PossuiIluminacaoPublica == "0" ? "selected" : "") ?>>Não</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Transporte utilizado</label>
                                            <input type="text" name="TransporteUtilizado" class="form-control"
                                                value="<?php echo $TransporteUtilizado; ?>">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Tem cuidador?</label>
                                            <select name="TemCuidador" class="form-select">
                                                <option value="">Selecione</option>
                                                <option value="1" <?= ($TemCuidador == "1" ? "selected" : "") ?>>Sim</option>
                                                <option value="0" <?= ($TemCuidador == "0" ? "selected" : "") ?>>Não</option>
                                            </select>

                                            <input type="text" name="NomeContatoCuidador"
                                                placeholder="Nome e contato do cuidador"
                                                class="form-control mt-2"
                                                value="<?php echo $NomeContatoCuidador; ?>">
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- Fim do card do DADOS ECONÔMICOS E SOCIOASSISTENCIAIS -->

                        <!-- HISTÓRICO MÉDICO -->
                        <br>
                        <h1 class="h3 mb-3">HISTÓRICO MÉDICO</h1>
                        <!-- <div class="col-11">
                            <div class="card shadow-lg">
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-md-4"><label class="form-label">Está em acompanhamento médico?</label>
                                            <select name="AcompanhamentoMedico" class="form-select"><?php foreach (["", "1", "0"] as $a) {
                                                                                                        $sel = (($dados['AcompanhamentoMedico'] ?? '') == $a) ? 'selected' : '';
                                                                                                        echo "<option value='$a' $sel>" . ($a == "1" ? "Sim" : ($a == "0" ? "Não" : "Selecione")) . "</option>";
                                                                                                    } ?></select>
                                        </div>
                                        <div class="col-md-8"><label class="form-label">Motivo / Especialidade</label>
                                            <input type="text" name="MotivoAcompanhamento" class="form-control" value="<?php echo htmlspecialchars($dados['MotivoAcompanhamento'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-4"><label class="form-label">Uso contínuo de medicamentos?</label>
                                            <select name="UsoMedicamentos" class="form-select"><?php foreach (["", "1", "0"] as $a) {
                                                                                                    $sel = (($dados['UsoMedicamentos'] ?? '') == $a) ? 'selected' : '';
                                                                                                    echo "<option value='$a' $sel>" . ($a == "1" ? "Sim" : ($a == "0" ? "Não" : "Selecione")) . "</option>";
                                                                                                } ?></select>
                                        </div>
                                        <div class="col-md-8"><label class="form-label">Quais?</label>
                                            <input type="text" name="QuaisMedicamentos" class="form-control" value="<?php echo htmlspecialchars($dados['QuaisMedicamentos'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                        </div>
                                    </div>
                                    <div class="mb-3"><label class="form-label">Doença crônica diagnosticada</label>
                                        <input type="text" name="DoencaCronica" class="form-control" value="<?php echo htmlspecialchars($dados['DoencaCronica'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">Já fez fisioterapia?</label>
                                            <select name="TratamentoFisioterapia" class="form-select">
                                                <?php foreach (["", "1", "0"] as $a) {
                                                    $sel = (($dados['TratamentoFisioterapia'] ?? '') == $a) ? 'selected' : '';
                                                    echo "<option value='$a' $sel>" . ($a === "1" ? "Sim" : ($a === "0" ? "Não" : "Selecione")) . "</option>";
                                                } ?>
                                            </select>
                                        </div>
                                        <div class="col-md-8">
                                            <label class="form-label">Motivo</label>
                                            <input type="text" name="MotivoFisioterapia" class="form-control" value="<?php echo htmlspecialchars($dados['MotivoFisioterapia'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                        <div class="col-11">
                            <div class="card shadow-lg">
                                <div class="card-body">

                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">Está em acompanhamento médico?</label>
                                            <select name="AcompanhamentoMedico" class="form-select">
                                                <option value="">Selecione</option>
                                                <option value="1" <?= ($AcompanhamentoMedico == "1" ? "selected" : "") ?>>Sim</option>
                                                <option value="0" <?= ($AcompanhamentoMedico == "0" ? "selected" : "") ?>>Não</option>
                                            </select>
                                        </div>
                                        <div class="col-md-8">
                                            <label class="form-label">Motivo / Especialidade</label>
                                            <input type="text" name="MotivoAcompanhamento" class="form-control"
                                                value="<?php echo $MotivoAcompanhamento; ?>">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">Uso contínuo de medicamentos?</label>
                                            <select name="UsoMedicamentos" class="form-select">
                                                <option value="">Selecione</option>
                                                <option value="1" <?= ($UsoMedicamentos == "1" ? "selected" : "") ?>>Sim</option>
                                                <option value="0" <?= ($UsoMedicamentos == "0" ? "selected" : "") ?>>Não</option>
                                            </select>
                                        </div>
                                        <div class="col-md-8">
                                            <label class="form-label">Quais?</label>
                                            <input type="text" name="QuaisMedicamentos" class="form-control"
                                                value="<?php echo $QuaisMedicamentos; ?>">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Doença crônica diagnosticada</label>
                                        <input type="text" name="DoencaCronica" class="form-control"
                                            value="<?php echo $DoencaCronica; ?>">
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">Já realizou cirurgia?</label>
                                            <select name="CirurgiaRealizada" class="form-select">
                                                <option value="">Selecione</option>
                                                <option value="1" <?= ($CirurgiaRealizada == "1" ? "selected" : "") ?>>Sim</option>
                                                <option value="0" <?= ($CirurgiaRealizada == "0" ? "selected" : "") ?>>Não</option>
                                            </select>
                                        </div>
                                        <div class="col-md-8">
                                            <label class="form-label">Qual / Quando?</label>
                                            <input type="text" name="QualCirurgiaQuando" class="form-control"
                                                value="<?php echo $QualCirurgiaQuando; ?>">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Limitações físicas / locomoção</label>
                                        <input type="text" name="LimitacoesLocomocao" class="form-control"
                                            value="<?php echo $LimitacoesLocomocao; ?>">
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">Já fez fisioterapia?</label>
                                            <select name="TratamentoFisioterapia" class="form-select">
                                                <option value="">Selecione</option>
                                                <option value="1" <?= ($TratamentoFisioterapia == "1" ? "selected" : "") ?>>Sim</option>
                                                <option value="0" <?= ($TratamentoFisioterapia == "0" ? "selected" : "") ?>>Não</option>
                                            </select>
                                        </div>
                                        <div class="col-md-8">
                                            <label class="form-label">Motivo</label>
                                            <input type="text" name="MotivoFisioterapia" class="form-control"
                                                value="<?php echo $MotivoFisioterapia; ?>">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">Pratica atividade física?</label>
                                            <select name="PraticaAtividadeFisica" class="form-select">
                                                <option value="">Selecione</option>
                                                <option value="1" <?= ($PraticaAtividadeFisica == "1" ? "selected" : "") ?>>Sim</option>
                                                <option value="0" <?= ($PraticaAtividadeFisica == "0" ? "selected" : "") ?>>Não</option>
                                            </select>
                                        </div>
                                        <div class="col-md-8">
                                            <label class="form-label">Qual / Frequência</label>
                                            <input type="text" name="TipoFrequenciaAtividade" class="form-control"
                                                value="<?php echo $TipoFrequenciaAtividade; ?>">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Recomendação médica para evitar esforço físico?</label>
                                        <select name="RecomendacaoEsforcoFisico" class="form-select">
                                            <option value="">Selecione</option>
                                            <option value="1" <?= ($RecomendacaoEsforcoFisico == "1" ? "selected" : "") ?>>Sim</option>
                                            <option value="0" <?= ($RecomendacaoEsforcoFisico == "0" ? "selected" : "") ?>>Não</option>
                                        </select>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">É fumante?</label>
                                            <select name="Fumante" class="form-select">
                                                <option value="">Selecione</option>
                                                <option value="1" <?= ($Fumante == "1" ? "selected" : "") ?>>Sim</option>
                                                <option value="0" <?= ($Fumante == "0" ? "selected" : "") ?>>Não</option>
                                            </select>
                                        </div>
                                        <div class="col-md-8">
                                            <label class="form-label">Há quanto tempo?</label>
                                            <input type="text" name="TempoFumante" class="form-control"
                                                value="<?php echo $TempoFumante; ?>">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">Usa bebidas alcoólicas?</label>
                                            <select name="BebidaAlcoolica" class="form-select">
                                                <option value="">Selecione</option>
                                                <option value="1" <?= ($BebidaAlcoolica == "1" ? "selected" : "") ?>>Sim</option>
                                                <option value="0" <?= ($BebidaAlcoolica == "0" ? "selected" : "") ?>>Não</option>
                                            </select>
                                        </div>
                                        <div class="col-md-8">
                                            <label class="form-label">Frequência</label>
                                            <input type="text" name="FrequenciaAlcool" class="form-control"
                                                value="<?php echo $FrequenciaAlcool; ?>">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Histórico familiar de doenças</label>
                                        <textarea name="HistoricoFamiliarDoencas" class="form-control"><?php echo $HistoricoFamiliarDoencas; ?></textarea>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">Alergia a medicamentos?</label>
                                            <select name="AlergiaMedicamento" class="form-select">
                                                <option value="">Selecione</option>
                                                <option value="1" <?= ($AlergiaMedicamento == "1" ? "selected" : "") ?>>Sim</option>
                                                <option value="0" <?= ($AlergiaMedicamento == "0" ? "selected" : "") ?>>Não</option>
                                            </select>
                                        </div>
                                        <div class="col-md-8">
                                            <label class="form-label">Quais?</label>
                                            <input type="text" name="QuaisAlergias" class="form-control"
                                                value="<?php echo $QuaisAlergias; ?>">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Observações adicionais de saúde</label>
                                        <textarea name="ObsSaude" class="form-control"><?php echo $ObsSaude; ?></textarea>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- Fim do card do Histórico Médico -->


                        <br>
                        <!-- Exemplo da nova seção, imitando a estrutura do cadastro -->
                        <h1 class=" h3 mb-3">OUTROS DADOS</h1>
                        <div class="col-11">
                            <div class="card shadow-lg">
                                <div class="card-body">
                                    <h5>DADOS PARA CADASTRO</h5>
                                    <hr class="close-hr">
                                    <br>
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <label for="CPF" class="form-label">CPF</label>
                                            <input type="text" value="<?php echo $CPF; ?>" class="form-control" id="CPF" name="CPF" autocomplete="off">
                                        </div>
                                        <div class="col-6">
                                            <label for="Identidade" class="form-label">Identidade</label>
                                            <input type="text" value="<?php echo $Identidade; ?>" class="form-control" id="Identidade" name="Identidade" autocomplete="off">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-12">
                                            <label for="NIS" class="form-label">NIS</label>
                                            <input type="text" value="<?php echo $NIS; ?>" class="form-control" id="NIS" name="NIS" autocomplete="off">
                                        </div>
                                    </div>

                                    <br>
                                    <h5>INFORMAÇÕES ADICIONAIS</h5>
                                    <hr class="close-hr"><br>

                                    <div class="row mb-3">
                                        <div class="col-12">
                                            <label for="E-mail" class="form-label">E-mail</label>
                                            <input type="text" value="<?php echo $Email; ?>" class="form-control" id="Email" name="Email" autocomplete="off">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <label for="Escolaridade" class="form-label">Escolaridade</label>
                                            <select class="form-select" id="Escolaridade" name="Escolaridade">
                                                <option value="<?php echo $Escolaridade; ?>" selected>
                                                    <?php echo $Escolaridade; ?>
                                                </option>
                                                <option value="Sem educação">Sem educação</option>
                                                <option value="Fundamental incompleto">Fundamental incompleto</option>
                                                <option value="Fundamental completo">Fundamental completo</option>
                                                <option value="Médio incompleto">Médio incompleto</option>
                                                <option value="Médio completo">Médio completo</option>
                                                <option value="Superior incompleto">Superior incompleto</option>
                                                <option value="Superior completo">Superior completo</option>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <label for="EstadoCivil" class="form-label">Estado civil</label>
                                            <select class="form-select" id="EstadoCivil" name="EstadoCivil">
                                                <option value="<?php echo $EstadoCivil; ?>" selected>
                                                    <?php echo $EstadoCivil; ?>
                                                </option>
                                                <option value="Solteiro">Solteiro</option>
                                                <option value="Casado">Casado</option>
                                                <option value="Separado">Separado</option>
                                                <option value="Viúvo">Viúvo</option>
                                                <option value="União estável">União estável</option>
                                                <option value="Outro">Outro</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-12">
                                            <label for="Profissao" class="form-label">Profissão</label>
                                            <input type="text" value="<?php echo $Profissao; ?>" class="form-control" id="Profissao" name="Profissao" autocomplete="off">
                                        </div>
                                    </div>

                                    <br>
                                    <h5>RESPONSÁVEIS</h5>
                                    <hr class="close-hr"><br>

                                    <div class="mb-3">
                                        <label for="NomeResp1" class="form-label">Nome do responsável 1</label>
                                        <input type="text" value="<?php echo $NomeResp1; ?>" class="form-control" id="NomeResp1" name="NomeResp1" autocomplete="off">
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <label for="Parentesco" class="form-label">Parentesco</label>
                                            <select class="form-select" id="Parentesco" name="Parentesco">
                                                <option value="<?php echo $Parentesco; ?>" selected>
                                                    <?php echo $Parentesco; ?>
                                                </option>
                                                <option value="Mãe">Mãe</option>
                                                <option value="Pai">Pai</option>
                                                <option value="Avô/Avó">Avô/Avó</option>
                                                <option value="Madrasta">Madrasta</option>
                                                <option value="Padrasto">Padrasto</option>
                                                <option value="Cuidador">Cuidador</option>
                                                <option value="Outro">Outro</option>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <label for="CpfResp1" class="form-label">CPF</label>
                                            <input type="text" value="<?php echo $CpfResp1; ?>" class="form-control" id="CpfResp1" name="CpfResp1" autocomplete="off">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <label for="WhatsAppResp1" class="form-label">WhatsApp</label>
                                            <input type="text" value="<?php echo $WhatsAppResp1; ?>" class="form-control" id="WhatsAppResp1" name="WhatsAppResp1" autocomplete="off">
                                        </div>
                                        <div class="col-6">
                                            <label for="TelefoneResp1" class="form-label">Telefone</label>
                                            <input type="text" value="<?php echo $TelefoneResp1; ?>" class="form-control" id="TelefoneResp1" name="TelefoneResp1" autocomplete="off">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-12">
                                            <label for="NomeResp2" class="form-label">Nome do responsável 2</label>
                                            <input type="text" value="<?php echo $NomeResp2; ?>" class="form-control" id="NomeResp2" name="NomeResp2" autocomplete="off">
                                        </div>
                                    </div>

                                    <br>
                                    <h5>OUTROS</h5>
                                    <hr class="close-hr"><br>
                                    <div class="mb-3">
                                        <label for="Obs" class="form-label">Observação</label>
                                        <textarea rows="5" class="form-control" id="Obs" name="Obs" autocomplete="off"><?php echo $Obs; ?></textarea>
                                    </div>

                                    <div style="text-align: right;">
                                        <button type="button" id="submitButton2" class="btn btn-primary">
                                            Salvar alterações
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </main>

            <footer class="footer">
                <?php require_once $_SESSION['BASE_PATH'] . '/template/footer.php'; ?>
            </footer>
        </div>
    </div>
    <script src="<?php echo $_SESSION['BASE_URL']; ?>/assets/js/app.js"></script>
</body>

</html>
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
        })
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
    $('#CPF').mask('000.000.000-00', {
        reverse: true
    });
    $('.cnpj').mask('00.000.000/0000-00', {
        reverse: true
    });
    $('.money').mask('000.000.000.000.000,00', {
        reverse: true
    });
    $('.money2').mask("#.##0,00", {
        reverse: true
    });
    $('.ip_address').mask('0ZZ.0ZZ.0ZZ.0ZZ', {
        translation: {
            'Z': {
                pattern: /[0-9]/,
                optional: true
            }
        }
    });
    $('.ip_address').mask('099.099.099.099');
    $('.percent').mask('##0,00%', {
        reverse: true
    });
    $('.clear-if-not-match').mask("00/00/0000", {
        clearIfNotMatch: true
    });
    $('.placeholder').mask("00/00/0000", {
        placeholder: "__/__/____"
    });
    $('.fallback').mask("00r00r0000", {
        translation: {
            'r': {
                pattern: /[\/]/,
                fallback: '/'
            },
            placeholder: "__/__/____"
        }
    });
    $('.selectonfocus').mask("00/00/0000", {
        selectOnFocus: true
    });
</script>
<script type="text/javascript">
    $("#CPF").keydown(function() {
        try {
            $("#CPF").unmask();
        } catch (e) {}
        var tamanho = $("#CPF").val().length;
        if (tamanho < 11) {
            $("#CPF").mask("999.999.999-99");
        } else {
            $("#CPF").mask("99.999.999/9999-99");
        }
        var elem = this;
        setTimeout(function() {
            elem.selectionStart = elem.selectionEnd = 10000;
        }, 0);
        var currentValue = $(this).val();
        $(this).val('');
        $(this).val(currentValue);
    });
</script>
<script type="text/javascript">
    $("#CpfResp1").keydown(function() {
        try {
            $("#CpfResp1").unmask();
        } catch (e) {}
        var tamanho = $("#CpfResp1").val().length;
        if (tamanho < 11) {
            $("#CpfResp1").mask("999.999.999-99");
        } else {
            $("#CpfResp1").mask("99.999.999/9999-99");
        }
        var elem = this;
        setTimeout(function() {
            elem.selectionStart = elem.selectionEnd = 10000;
        }, 0);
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
                    if (idade < 18) {
                        mensagem = "Menor de 18";
                        bgColor = "#5CBBF2";
                    } else if (idade >= 60) {
                        mensagem = "60+";
                        bgColor = "#A15CF2";
                    }
                    $(this).attr("data-bs-toggle", "tooltip")
                        .attr("data-bs-placement", "top")
                        .attr("title", mensagem)
                        .tooltip("show");
                    $(".tooltip-inner").css({
                        "background-color": bgColor,
                        "color": textColor
                    });
                    $(".tooltip-arrow::before").css("background-color", bgColor);
                    setTimeout(() => {
                        $(this).tooltip("dispose");
                    }, 3000);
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
                    ready() {
                        saveCroppedImage();
                    },
                    crop() {
                        saveCroppedImage();
                    }
                });
            };
            reader.readAsDataURL(file);
        } else {
            alert("Por favor, envie apenas imagens no formato JPEG, JPG ou PNG.");
            uploadImage.value = '';
        }
    });
    document.getElementById('rotateLeft').addEventListener('click', () => {
        if (cropper) cropper.rotate(-90);
    });
    document.getElementById('rotateRight').addEventListener('click', () => {
        if (cropper) cropper.rotate(90);
    });
    document.getElementById('flipHorizontal').addEventListener('click', () => {
        if (cropper) cropper.scaleX(cropper.getData().scaleX === 1 ? -1 : 1);
    });
    document.getElementById('flipVertical').addEventListener('click', () => {
        if (cropper) cropper.scaleY(cropper.getData().scaleY === 1 ? -1 : 1);
    });

    function saveCroppedImage() {
        if (cropper) {
            cropper.getCroppedCanvas().toBlob((blob) => {
                const file = new File([blob], "foto-ajustada.jpg", {
                    type: "image/jpeg"
                });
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
    document.getElementById('submitButton2').addEventListener('click', function() {
        const submitButton2 = document.getElementById('submitButton2');
        const form = document.getElementById('formulario');
        submitButton2.innerHTML = `
        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
        Aguarde...
    `;
        submitButton2.disabled = true;
        form.submit();
    });
</script>