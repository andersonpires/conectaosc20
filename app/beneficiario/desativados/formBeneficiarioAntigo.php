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
    header("Location:" . dirname($_SERVER['SERVER_NAME']) . "/../../login.php?redirect=$redirect_url"); // Redireciona para o login com o endereço de volta via GET
    exit(); // Garante que o código abaixo não será executado
}

require_once $_SESSION['BASE_PATH'] . '/checa-token.php';
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <?php require_once $_SESSION['BASE_PATH'] . '/template/header.php'; ?>
    <style>
        .tooltip .tooltip-inner {
            background-color: #007bff;
            color: #ffffff;
        }

        .img-cover {
            object-fit: cover;
            object-position: center;
        }

        .checkbox-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            align-items: center;
            margin: 20px;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .checkbox-item input {
            transform: scale(1.2);
        }
    </style>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
</head>

<!-- Carrega jQuery de fontes externas -->
<script src="//code.jquery.com/jquery-3.2.1.min.js"></script>

<body>

    <div class="wrapper">

        <?php require_once $_SESSION['BASE_PATH'] . '/template/menu.php'; ?>



        <div class="main">

            <?php require_once $_SESSION['BASE_PATH'] . '/template/topo.php'; ?>

            <script src="<?php echo $_SESSION['BASE_URL']; ?>/assets/js/app.js"></script>



            <main class="content">

                <div class="container-fluid p-0">



                    <?php

                    // Exibe mensagem vinda da URL

                    $msg = "";

                    $url = $_SERVER['REQUEST_URI'];

                    $urlDecoded = urldecode($url);

                    if (strpos($urlDecoded, '=') !== false) {

                        $params = explode('&', $urlDecoded);

                        $tipomsg = explode('?', $params[0])[1];

                        $tipomsg = explode('=', $tipomsg)[0];

                        $msg = explode('=', $params[0])[1];

                    }

                    if ($msg != "") {

                        if ($tipomsg == "msg") {

                    ?>

                            <div class="alert alert-success" role="alert">

                                <?php echo $msg ?>

                            </div>

                        <?php

                        } elseif ($tipomsg == "erro") {

                        ?>

                            <div class="alert alert-danger" role="alert">

                                <?php echo $msg ?>

                            </div>

                    <?php

                        }

                    }

                    ?>

                    <form action="cadBeneficiario.php" id="formulario" enctype="multipart/form-data" method="post">

                        <h1 class="h3 mb-3">DADOS DE INSCRIÇÃO</h1>

                        <div class="col-11">

                            <div class="card shadow-lg">

                                <div class="card-body">

                                    <h5>OBRIGATÓRIOS</h5>

                                    <hr class="close-hr">

                                    <div class="row mb-3">

                                        <div class="mb-3 col-8">

                                            <label for="Nome" class="form-label">Nome*</label>

                                            <input type="text" class="form-control" id="Nome" name="Nome" required autocomplete="off">

                                            <input type="hidden" name="Colaborador" value="<?php echo $_SESSION['Cod'] ?>">

                                        </div>

                                        <div class="mb-3 col-4">

                                            <label for="Apelido" class="form-label">Apelido</label>

                                            <input type="text" class="form-control" id="Apelido" name="Apelido" autocomplete="off">

                                        </div>

                                    </div>

                                    <div class="row mb-3">

                                        <div class="col-6">

                                            <label for="Nascimento" class="form-label">Nascimento*</label>

                                            <input type="text" class="form-control" id="Nascimento" name="Nascimento" required autocomplete="off">

                                        </div>

                                        <div class="col-6">

                                            <label for="SexoBio" class="form-label">Sexo</label>

                                            <select class="form-select" aria-label="Selecione" id="SexoBio" name="SexoBio">

                                                <option value="Feminino" selected>Feminino</option>

                                                <option value="Masculino">Masculino</option>

                                            </select>

                                        </div>

                                    </div>

                                    <div class="mb-3">

                                        <label for="Endereco" class="form-label">Endereço*</label>

                                        <input type="text" class="form-control" id="Endereco" name="Endereco" required autocomplete="off">

                                    </div>

                                    <div class="row mb-3">

                                        <div class="col-5">

                                            <label for="Bairro" class="form-label">Bairro*</label>

                                            <input type="text" class="form-control" id="Bairro" name="Bairro" required autocomplete="off">

                                        </div>

                                        <div class="col-4">

                                            <label for="Cidade" class="form-label">Cidade*</label>

                                            <input type="text" class="form-control" id="Cidade" name="Cidade" value="Eusébio" required autocomplete="off">

                                        </div>

                                        <div class="col-3">

                                            <label for="UF" class="form-label">UF*</label>

                                            <select class="form-select" aria-label="Selecione o Estado" id="UF" name="UF">

                                                <option value="AC">AC</option>

                                                <option value="AL">AL</option>

                                                <option value="AP">AP</option>

                                                <option value="AM">AM</option>

                                                <option value="BA">BA</option>

                                                <option value="CE" selected>CE</option>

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

                                            <input type="text" class="form-control" id="WhatsApp" name="WhatsApp" autocomplete="off">

                                        </div>

                                        <div class="col-6">

                                            <label for="Telefone" class="form-label">Telefone</label>

                                            <input type="text" class="form-control" id="Telefone" name="Telefone" autocomplete="off">

                                        </div>

                                    </div>

                                    <div class="mb-3">

                                        <label for="uploadImage" class="form-label">Foto beneficiário</label>

                                        <input class="form-control mb-3" type="file" name="foto" id="uploadImage" accept=".jpeg, .jpg, .png">

                                        <div id="previewContainer" style="display: none; margin-top: 10px;">

                                            <img id="preview" style="width: 300px; height: 300px; margin-top: 10px;">

                                            <div id="cropControls" style="display: none; margin-top: 10px;">

                                                <button id="rotateLeft">Girar Esquerda</button>

                                                <button id="rotateRight">Girar Direita</button>

                                                <button id="flipHorizontal">Inverter Horizontal</button>

                                                <button id="flipVertical">Inverter Vertical</button>

                                            </div>

                                        </div>

                                    </div>

                                    <?php

                                    require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php';

                                    $sql = "SELECT * FROM tbProjeto ORDER BY NomeProjeto ASC";

                                    $busca = $pdo->query($sql);

                                    if ($busca && $busca->rowCount() > 0) {

                                    ?>

                                        <br>

                                        <div class="text-center mb3">

                                            <p class="text-center">SE É INSCRIÇÃO, SELECIONE OS INTERESSES:</p>

                                        </div>

                                        <div class="checkbox-container">

                                            <?php

                                            while ($dados = $busca->fetch(PDO::FETCH_ASSOC)) {

                                                $nomeProjeto = htmlspecialchars($dados['NomeProjeto'], ENT_QUOTES, 'UTF-8');

                                                $IdProjeto = $dados['IdProjeto'];

                                                echo '<div class="checkbox-item">';

                                                echo '<input type="checkbox" name="projetos[]" value="' . $IdProjeto . '" id="' . $IdProjeto . '">';

                                                echo '<label for="' . $IdProjeto . '">' . $nomeProjeto . '</label>';

                                                echo '</div>';

                                            }

                                            ?>

                                        </div>

                                    <?php

                                    } else {

                                        echo "<br><br>";

                                        echo '<p class="text-center">Nenhum interesse disponível ou erro ao acessar o banco de dados.</p>';

                                    }

                                    ?>

                                    <div style="text-align: right;">

                                        <button type="button" id="submitButton" class="btn btn-primary">Cadastrar</button>

                                    </div>

                                    <br><br>

                                </div>

                            </div>

                        </div>

                        <br>

                        <h1 class="h3 mb-3">DADOS ECONÔMICOS E SOCIOASSISTENCIAIS</h1>

                        <div class="col-11">

                            <div class="card shadow-lg">

                                <div class="card-body">

                                    <div class="row mb-3">

                                        <div class="col-md-4">

                                            <label class="form-label">Nº de pessoas na residência</label>

                                            <input type="number" name="NumPessoasReside" class="form-control">

                                        </div>

                                        <div class="col-md-8">

                                            <label class="form-label">Com quem mora</label>

                                            <select name="ComQuemMora" class="form-select">

                                                <option value="">Selecione</option>

                                                <option value="Sozinho">Sozinho</option>

                                                <option value="Família nuclear">Família nuclear</option>

                                                <option value="Parentes">Parentes</option>

                                                <option value="Outros">Outros</option>

                                            </select>

                                        </div>

                                    </div>

                                    <div class="mb-3">

                                        <label class="form-label">Dependentes sob responsabilidade</label>

                                        <textarea name="DependentesResponsabilidade" class="form-control"></textarea>

                                    </div>

                                    <div class="row mb-3">

                                        <div class="col-md-6">

                                            <label class="form-label">Participa de programa social</label>

                                            <input type="text" name="ParticipaProgramaSocial" class="form-control">

                                        </div>

                                        <div class="col-md-3">

                                            <label class="form-label">Renda mensal (R$)</label>

                                            <input type="number" step="0.01" name="RendaMensal" class="form-control">

                                        </div>

                                        <div class="col-md-3">

                                            <label class="form-label">Renda familiar (R$)</label>

                                            <input type="number" step="0.01" name="RendaFamiliar" class="form-control">

                                        </div>

                                    </div>

                                    <div class="mb-3">

                                        <label class="form-label">Outros projetos sociais (quais e onde)</label>

                                        <textarea name="BenefOutroProjeto" class="form-control"></textarea>

                                    </div>

                                    <div class="row mb-3">

                                        <div class="col-md-4">

                                            <label class="form-label">Situação de moradia</label>

                                            <select name="SituacaoMoradia" class="form-select">

                                                <option value="">Selecione</option>

                                                <option value="Própria">Própria</option>

                                                <option value="Alugada">Alugada</option>

                                                <option value="Cedida">Cedida</option>

                                                <option value="Ocupação / Invasão">Ocupação / Invasão</option>

                                                <option value="Outros">Outros</option>

                                            </select>

                                        </div>

                                        <div class="col-md-4">

                                            <label class="form-label">Tipo da construção</label>

                                            <select name="TipoConstrucao" class="form-select">

                                                <option value="">Selecione</option>

                                                <option value="Alvenaria">Alvenaria</option>

                                                <option value="Madeira">Madeira</option>

                                                <option value="Mista">Mista</option>

                                            </select>

                                        </div>

                                        <div class="col-md-4">

                                            <label class="form-label">Abastecimento de água</label>

                                            <select name="AbastecimentoAgua" class="form-select">

                                                <option value="">Selecione</option>

                                                <option value="Rede pública">Rede pública</option>

                                                <option value="Poço">Poço</option>

                                                <option value="Outro">Outro</option>

                                            </select>

                                        </div>

                                    </div>

                                    <div class="row mb-3">

                                        <div class="col-md-4">

                                            <label class="form-label">Esgotamento sanitário</label>

                                            <select name="EsgotamentoSanitario" class="form-select">

                                                <option value="">Selecione</option>

                                                <option value="Rede pública">Rede pública</option>

                                                <option value="Fossa séptica">Fossa séptica</option>

                                                <option value="Céu aberto">Céu aberto</option>

                                            </select>

                                        </div>

                                        <div class="col-md-4">

                                            <label class="form-label">Rede elétrica?</label>

                                            <select name="PossuiRedeEletrica" class="form-select">

                                                <option value="">Selecione</option>

                                                <option value="1">Sim</option>

                                                <option value="0">Não</option>

                                            </select>

                                        </div>

                                        <div class="col-md-4">

                                            <label class="form-label">Iluminação pública?</label>

                                            <select name="PossuiIluminacaoPublica" class="form-select">

                                                <option value="">Selecione</option>

                                                <option value="1">Sim</option>

                                                <option value="0">Não</option>

                                            </select>

                                        </div>

                                    </div>

                                    <div class="row mb-3">

                                        <div class="col-md-6">

                                            <label class="form-label">Transporte utilizado</label>

                                            <input type="text" name="TransporteUtilizado" class="form-control">

                                        </div>

                                        <div class="col-md-6">

                                            <label class="form-label">Tem cuidador?</label>

                                            <select name="TemCuidador" class="form-select">

                                                <option value="">Selecione</option>

                                                <option value="1">Sim</option>

                                                <option value="0">Não</option>

                                            </select>

                                            <input type="text" name="NomeContatoCuidador" placeholder="Nome e contato do cuidador" class="form-control mt-2">

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>



                        <br>

                        <h1 class="h3 mb-3">HISTÓRICO MÉDICO</h1>

                        <div class="col-11">

                            <div class="card shadow-lg">

                                <div class="card-body">

                                    <div class="row mb-3">

                                        <div class="col-md-4">

                                            <label class="form-label">Está em acompanhamento médico?</label>

                                            <select name="AcompanhamentoMedico" class="form-select">

                                                <option value="">Selecione</option>

                                                <option value="1">Sim</option>

                                                <option value="0">Não</option>

                                            </select>

                                        </div>

                                        <div class="col-md-8">

                                            <label class="form-label">Motivo / Especialidade</label>

                                            <input type="text" name="MotivoAcompanhamento" class="form-control">

                                        </div>

                                    </div>

                                    <div class="row mb-3">

                                        <div class="col-md-4">

                                            <label class="form-label">Uso contínuo de medicamentos?</label>

                                            <select name="UsoMedicamentos" class="form-select">

                                                <option value="">Selecione</option>

                                                <option value="1">Sim</option>

                                                <option value="0">Não</option>

                                            </select>

                                        </div>

                                        <div class="col-md-8">

                                            <label class="form-label">Quais?</label>

                                            <input type="text" name="QuaisMedicamentos" class="form-control">

                                        </div>

                                    </div>

                                    <div class="mb-3">

                                        <label class="form-label">Doença crônica diagnosticada</label>

                                        <input type="text" name="DoencaCronica" class="form-control">

                                    </div>

                                    <div class="row mb-3">

                                        <div class="col-md-4">

                                            <label class="form-label">Já realizou cirurgia?</label>

                                            <select name="CirurgiaRealizada" class="form-select">

                                                <option value="">Selecione</option>

                                                <option value="1">Sim</option>

                                                <option value="0">Não</option>

                                            </select>

                                        </div>

                                        <div class="col-md-8">

                                            <label class="form-label">Qual / Quando?</label>

                                            <input type="text" name="QualCirurgiaQuando" class="form-control">

                                        </div>

                                    </div>

                                    <div class="mb-3">

                                        <label class="form-label">Limitações físicas / locomoção</label>

                                        <input type="text" name="LimitacoesLocomocao" class="form-control">

                                    </div>

                                    <div class="row mb-3">

                                        <div class="col-md-4">

                                            <label class="form-label">Já fez fisioterapia?</label>

                                            <select name="TratamentoFisioterapia" class="form-select">

                                                <option value="">Selecione</option>

                                                <option value="1">Sim</option>

                                                <option value="0">Não</option>

                                            </select>

                                        </div>

                                        <div class="col-md-8">

                                            <label class="form-label">Motivo</label>

                                            <input type="text" name="MotivoFisioterapia" class="form-control">

                                        </div>

                                    </div>

                                    <div class="row mb-3">

                                        <div class="col-md-4">

                                            <label class="form-label">Pratica atividade física?</label>

                                            <select name="PraticaAtividadeFisica" class="form-select">

                                                <option value="">Selecione</option>

                                                <option value="1">Sim</option>

                                                <option value="0">Não</option>

                                            </select>

                                        </div>

                                        <div class="col-md-8">

                                            <label class="form-label">Qual / Frequência</label>

                                            <input type="text" name="TipoFrequenciaAtividade" class="form-control">

                                        </div>

                                    </div>

                                    <div class="mb-3">

                                        <label class="form-label">Recomendação médica para evitar esforço físico?</label>

                                        <select name="RecomendacaoEsforcoFisico" class="form-select">

                                            <option value="">Selecione</option>

                                            <option value="1">Sim</option>

                                            <option value="0">Não</option>

                                        </select>

                                    </div>

                                    <div class="row mb-3">

                                        <div class="col-md-4">

                                            <label class="form-label">É fumante?</label>

                                            <select name="Fumante" class="form-select">

                                                <option value="">Selecione</option>

                                                <option value="1">Sim</option>

                                                <option value="0">Não</option>

                                            </select>

                                        </div>

                                        <div class="col-md-8">

                                            <label class="form-label">Há quanto tempo?</label>

                                            <input type="text" name="TempoFumante" class="form-control">

                                        </div>

                                    </div>

                                    <div class="row mb-3">

                                        <div class="col-md-4">

                                            <label class="form-label">Usa bebidas alcoólicas?</label>

                                            <select name="BebidaAlcoolica" class="form-select">

                                                <option value="">Selecione</option>

                                                <option value="1">Sim</option>

                                                <option value="0">Não</option>

                                            </select>

                                        </div>

                                        <div class="col-md-8">

                                            <label class="form-label">Frequência</label>

                                            <input type="text" name="FrequenciaAlcool" class="form-control">

                                        </div>

                                    </div>

                                    <div class="mb-3">

                                        <label class="form-label">Histórico familiar de doenças</label>

                                        <textarea name="HistoricoFamiliarDoencas" class="form-control"></textarea>

                                    </div>

                                    <div class="row mb-3">

                                        <div class="col-md-4">

                                            <label class="form-label">Alergia a medicamentos?</label>

                                            <select name="AlergiaMedicamento" class="form-select">

                                                <option value="">Selecione</option>

                                                <option value="1">Sim</option>

                                                <option value="0">Não</option>

                                            </select>

                                        </div>

                                        <div class="col-md-8">

                                            <label class="form-label">Quais?</label>

                                            <input type="text" name="QuaisAlergias" class="form-control">

                                        </div>

                                    </div>

                                    <div class="mb-3">

                                        <label class="form-label">Observações adicionais de saúde</label>

                                        <textarea name="ObsSaude" class="form-control"></textarea>

                                    </div>

                                </div>

                            </div>

                        </div>

























                        <br>

                        <h1 class="h3 mb-3">OUTROS DADOS</h1>

                        <div class="col-11">

                            <div class="card shadow-lg">

                                <div class="card-body">

                                    <h5>DADOS PARA CADASTRO</h5>

                                    <hr class="close-hr">

                                    <br>

                                    <div class="row mb-3">

                                        <div class="col-6">

                                            <label for="CPF" class="form-label">CPF</label>

                                            <input type="text" class="form-control" id="CPF" name="CPF" autocomplete="off">

                                        </div>

                                        <div class="col-6">

                                            <label for="Identidade" class="form-label">Identidade</label>

                                            <input type="text" class="form-control" id="Identidade" name="Identidade" autocomplete="off">

                                        </div>

                                    </div>

                                    <div class="row mb-3">

                                        <div class="col-12">

                                            <label for="NIS" class="form-label">NIS</label>

                                            <input type="text" class="form-control" id="NIS" name="NIS" autocomplete="off">

                                        </div>

                                    </div>

                                    <br>

                                    <h5>INFORMAÇÕES ADICIONAIS</h5>

                                    <hr class="close-hr"><br>

                                    <div class="row mb-3">

                                        <div class="col-12">

                                            <label for="E-mail" class="form-label">E-mail</label>

                                            <input type="mail" class="form-control" id="E-mail" name="E-mail" autocomplete="off">

                                        </div>

                                    </div>

                                    <div class="row mb-3">

                                        <div class="col-6">

                                            <label for="Escolaridade" class="form-label">Escolaridade</label>

                                            <select class="form-select" aria-label="Selecione sua Escolaridade" id="Escolaridade" name="Escolaridade">

                                                <option value="Sem educação">Sem educação</option>

                                                <option value="Fundamental incompleto" selected>Fundamental incompleto</option>

                                                <option value="Fundamental completo">Fundamental completo</option>

                                                <option value="Médio incompleto">Médio incompleto</option>

                                                <option value="Médio completo">Médio completo</option>

                                                <option value="Superior incompleto">Superior incompleto</option>

                                                <option value="Superior completo">Superior completo</option>

                                            </select>

                                        </div>

                                        <div class="col-6">

                                            <label for="EstadoCivil" class="form-label">Estado civil</label>

                                            <select class="form-select" aria-label="Selecione seu estado civil" id="EstadoCivil" name="EstadoCivil">

                                                <option value="Solteiro" selected>Solteiro</option>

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

                                            <input type="text" class="form-control" id="Profissao" name="Profissao" autocomplete="off">

                                        </div>

                                    </div>

                                    <br>

                                    <h5>RESPONSÁVEIS</h5>

                                    <hr class="close-hr"><br>

                                    <div class="mb-3">

                                        <label for="NomeResp1" class="form-label">Nome do responsável 1</label>

                                        <input type="text" class="form-control" id="NomeResp1" name="NomeResp1" autocomplete="off">

                                    </div>

                                    <div class="row mb-3">

                                        <div class="col-6">

                                            <label for="Parentesco" class="form-label">Parentesco</label>

                                            <select class="form-select" aria-label="Parentesco" id="Parentesco" name="Parentesco">

                                                <option value="" selected></option>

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

                                            <input type="text" class="form-control" id="CpfResp1" name="CpfResp1" autocomplete="off">

                                        </div>

                                    </div>

                                    <div class="row mb-3">

                                        <div class="col-6">

                                            <label for="WhatsAppResp1" class="form-label">WhatsApp</label>

                                            <input type="text" class="form-control" id="WhatsAppResp1" name="WhatsAppResp1" autocomplete="off">

                                        </div>

                                        <div class="col-6">

                                            <label for="TelefoneResp1" class="form-label">Telefone</label>

                                            <input type="text" class="form-control" id="TelefoneResp1" name="TelefoneResp1" autocomplete="off">

                                        </div>

                                    </div>

                                    <div class="row mb-3">

                                        <div class="col-12">

                                            <label for="NomeResp2" class="form-label">Nome do responsável 2</label>

                                            <input type="text" class="form-control" id="NomeResp2" name="NomeResp2" autocomplete="off">

                                        </div>

                                    </div>

                                    <br>

                                    <h5>OUTROS</h5>

                                    <hr class="close-hr"><br>

                                    <div class="mb-3">

                                        <label for="Obs" class="form-label">Observação</label>

                                        <textarea rows="5" class="form-control" aria-label="Observações" id="Obs" name="Obs" autocomplete="off"></textarea>

                                    </div>

                                    <div style="text-align: right;">

                                        <button type="button" id="submitButton2" class="btn btn-primary">Salvar alterações</button>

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

                        const cropperElement = document.querySelector('.cropper-container');

                        cropperElement.style.touchAction = 'none';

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



        // Valida o formulário antes de enviar

        if (form.checkValidity()) {

            submitButton.innerHTML = `

            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>

            Aguarde...

        `;

            submitButton.disabled = true;

            form.submit();

        } else {

            form.reportValidity(); // Exibe as mensagens padrão do navegador

        }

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