<?php
require_once $_SESSION['BASE_PATH'] . '/checa-token.php';
require_once 'beneficiarioModel.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Tratamento de upload da foto
    $foto = $_FILES['foto'] ?? null;
    $fotoAtual = $_POST['fotoAtual'] ?? 'padrao.jfif';
    $nome_arquivo = $fotoAtual;

    if ($foto && $foto['error'] === UPLOAD_ERR_OK && !empty($foto['tmp_name'])) {
        preg_match("/\.(png|jpg|jpeg)$/i", $foto["name"], $ext);
        if (!empty($ext)) {
            $nome_arquivo = md5(uniqid(time())) . "." . $ext[1];
            $destino = $_SESSION['BASE_PATH'] . "/assets/img/fotos/" . $nome_arquivo;
            move_uploaded_file($foto['tmp_name'], $destino);
        }
    }

    $_POST['Foto'] = $nome_arquivo;

    if (isset($_POST['IdUsuario'])) {
        // UPDATE
        $sucesso = BeneficiarioModel::update($_POST);
        if ($sucesso) {
            $idsProjetosSelecionados = $_POST['projetos'] ?? [];
            BeneficiarioModel::salvarInteresses($_POST['IdUsuario'], $idsProjetosSelecionados);

            $cpf = preg_replace('/[^0-9]/', '', $_POST['CPF']);
            header("Location: beneficiarioController.php?cpf=$cpf&msg=Registro+atualizado+com+sucesso!");
            exit;
        }
    } else {
        // CREATE
        $idUsuario = BeneficiarioModel::create($_POST);
        if ($idUsuario) {
            $idsProjetosSelecionados = $_POST['projetos'] ?? [];
            BeneficiarioModel::salvarInteresses($idUsuario, $idsProjetosSelecionados);

            $cpf = preg_replace('/[^0-9]/', '', $_POST['CPF']);
            header("Location: beneficiarioController.php?cpf=$cpf&msg=Cadastro+realizado+com+sucesso!");
            exit;
        }
    }
}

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
                    $msg = $_POST['msg'] ?? '';
                    $erro = $_POST['erro'] ?? '';
                    if ($msg): ?>
                        <div class="alert alert-success" role="alert">
                            <?= htmlspecialchars($msg) ?>
                        </div>
                    <?php elseif ($erro): ?>
                        <div class="alert alert-danger" role="alert">
                            <?= htmlspecialchars($erro) ?>
                        </div>
                    <?php endif;

                    $cpfInformado = isset($_POST['CPF']);
                    $modoEdicao = isset($_POST['IdUsuario']);
                    $cpf = $_POST['CPF'] ?? '';

                    // Se não tiver CPF, mostra apenas o campo para digitá-lo
                    if (!$cpfInformado) {
                    ?>
                        <form method="GET" action="beneficiarioController.php">
                            <div class="card shadow p-4 col-md-6 mx-auto mt-5">
                                <h3 class="mb-3">Digite o CPF para continuar</h3>
                                <div class="mb-3">
                                    <input type="text" class="form-control" name="cpf" id="cpfInput" maxlength="11" placeholder="Somente números" required autofocus>
                                    <div id="cpfStatus" class="mt-2" style="font-weight: bold;"></div>
                                </div>
                                <button type="submit" class="btn btn-primary">Enviar</button>
                            </div>
                        </form>

            </main>

            <footer class="footer">
                <?php require_once $_SESSION['BASE_PATH'] . '/template/footer.php'; ?>
            </footer>
        </div>
</body>

</html>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.12/jquery.mask.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        const cpfInput = $('#cpfInput');
        const submitButton = cpfInput.closest('.card').find('button[type="submit"]');
        const statusDiv = $('#cpfStatus');
        const token = '23083|xIkXyKYtUHwxOrhuZK6ej7ZuxkHbAOPK';

        // Inicialização da Máscara
        cpfInput.mask('000.000.000-00', {
            reverse: true
        });

        // Função de atualização de status
        function updateValidationStatus(isValid) {
            submitButton.html('Enviar');
            if (isValid === null) {
                statusDiv.html('');
                submitButton.prop('disabled', false);
            } else if (isValid === true) {
                statusDiv.html('<span style="color: green;">CPF validado.</span>');
                submitButton.prop('disabled', false);
            } else if (isValid === false) {
                statusDiv.html('<span style="color: red;">CPF inválido.</span>');
                submitButton.prop('disabled', false);
            } else {
                statusDiv.html('<span style="color: orange;">Erro na validação.</span>');
                submitButton.prop('disabled', false);
            }
        }

        // Lógica de Validação AJAX
        cpfInput.on('keyup blur', function() {
            const rawCpf = $(this).val().replace(/\D/g, '');

            if (rawCpf.length === 11) {
                submitButton.prop('disabled', false);
                submitButton.html('<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> <span role="status">Validando...</span>');
                statusDiv.html('');

                $.ajax({
                    url: 'https://api.invertexto.com/v1/validator',
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        token: '23083|xIkXyKYtUHwxOrhuZK6ej7ZuxkHbAOPK', // O jQuery vai codificar o pipe '|' corretamente
                        value: rawCpf, // Voltamos a usar a variável digitada, em vez do fixo
                        type: 'cpf'
                    },
                    success: function(response) {
                        // A API retorna valid: true ou false
                        const isValid = response.valid === true;
                        updateValidationStatus(isValid);
                    },
                    error: function(xhr, status, error) {
                        // Abra o console (F12) para ver o erro real se cair aqui
                        console.error('Detalhes do erro:', xhr.responseText);
                        updateValidationStatus('error');
                    }
                });
            } else {
                updateValidationStatus(null);
            }
        });
    });
</script>

<?php exit;
                    }
?>

<form action="beneficiarioController.php" id="formulario" enctype="multipart/form-data" method="post">
    <?php if ($modoEdicao): ?>
        <input type="hidden" name="IdUsuario" value="<?= $_POST['IdUsuario'] ?>">
        <input type="hidden" name="IdColaboradorAlt" value="<?= $_SESSION['Cod'] ?>">
        <input type="hidden" name="TimeAlterado" value="<?= date('Y-m-d H:i:s') ?>">

    <?php else: ?>
        <input type="hidden" name="IdColaboradorEnt" value="<?= $_SESSION['Cod'] ?>">
        <input type="hidden" name="TimeEntrada" value="<?= date('Y-m-d H:i:s') ?>">
    <?php endif; ?>
    <h1 class="h3 mb-3">DADOS DE INSCRIÇÃO</h1>
    <div class="col-11">
        <div class="card shadow-lg">
            <div class="card-body">
                <h5>OBRIGATÓRIOS</h5>
                <hr class="close-hr">
                <div class="row mb-3">
                    <div class="mb-3 col-8">
                        <label for="Nome" class="form-label">Nome*</label>
                        <input type="text" class="form-control" id="Nome" name="Nome" value="<?= $_POST['Nome'] ?? '' ?>" required autocomplete="off">
                        <input type="hidden" name="Colaborador" value="<?php echo $_SESSION['Cod'] ?>">
                    </div>
                    <div class="mb-3 col-4">
                        <label for="Apelido" class="form-label">Apelido</label>
                        <input type="text" class="form-control" id="Apelido" name="Apelido" value="<?= $_POST['Apelido'] ?? '' ?>" autocomplete="off">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="Nascimento" class="form-label">Nascimento*</label>
                        <input type="text" class="form-control" id="Nascimento" name="Nascimento" required value="<?= $_POST['Nascimento'] ?? '' ?>" autocomplete="off">
                    </div>
                    <div class="col-6">
                        <label for="SexoBio" class="form-label">Sexo</label>
                        <select class="form-select" aria-label="Selecione" id="SexoBio" name="SexoBio">
                            <option value="Feminino" <?= ($_POST['SexoBio'] ?? '') == 'Feminino' ? 'selected' : '' ?>>Feminino</option>
                            <option value="Masculino" <?= ($_POST['SexoBio'] ?? '') == 'Masculino' ? 'selected' : '' ?>>Masculino</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="Endereco" class="form-label">Endereço*</label>
                    <input type="text" class="form-control" id="Endereco" name="Endereco" required value="<?= $_POST['Endereco'] ?? '' ?>" autocomplete="off">
                </div>
                <div class="row mb-3">
                    <div class="col-5">
                        <label for="Bairro" class="form-label">Bairro*</label>
                        <input type="text" class="form-control" id="Bairro" name="Bairro" required value="<?= $_POST['Bairro'] ?? '' ?>" autocomplete="off">
                    </div>
                    <div class="col-4">
                        <label for="Cidade" class="form-label">Cidade*</label>
                        <input type="text" class="form-control" id="Cidade" name="Cidade" value="Eusébio" required autocomplete="off">
                    </div>
                    <div class="col-3">
                        <label for="UF" class="form-label">UF*</label>
                        <select class="form-select" aria-label="Selecione o Estado" id="UF" name="UF">
                            <?php
                            $estados = [
                                "AC",
                                "AL",
                                "AP",
                                "AM",
                                "BA",
                                "CE",
                                "DF",
                                "ES",
                                "GO",
                                "MA",
                                "MT",
                                "MS",
                                "MG",
                                "PA",
                                "PB",
                                "PR",
                                "PE",
                                "PI",
                                "RJ",
                                "RN",
                                "RS",
                                "RO",
                                "RR",
                                "SC",
                                "SP",
                                "SE",
                                "TO"
                            ];
                            $estadoSelecionado = $_POST['UF'] ?? 'CE'; // padrão para CE se não vier nada
                            foreach ($estados as $uf) {
                                $selected = ($uf === $estadoSelecionado) ? 'selected' : '';
                                echo "<option value=\"$uf\" $selected>$uf</option>";
                            }
                            ?>
                        </select>

                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="WhatsApp" class="form-label">WhatsApp</label>
                        <input type="text" class="form-control" id="WhatsApp" name="WhatsApp" value="<?= $_POST['WhatsApp'] ?? '' ?>" autocomplete="off">
                    </div>
                    <div class="col-6">
                        <label for="Telefone" class="form-label">Telefone</label>
                        <input type="text" class="form-control" id="Telefone" name="Telefone" value="<?= $_POST['Telefone'] ?? '' ?>" autocomplete="off">
                    </div>
                </div>
                <div class="mb-3">
                    <?php
                    $fotoAtual = $_POST['Foto'] ?? 'padrao.jfif';
                    $caminhoFoto = $_SESSION['BASE_URL'] . "/assets/img/fotos/" . $fotoAtual;
                    ?>
                    <br>
                    <img src="<?= htmlspecialchars($caminhoFoto) ?>" class="rounded-circle img-cover" width="100px" height="100px" id="currentPhoto">
                    <br>
                    <label for="uploadImage" class="form-label">Foto beneficiário</label>
                    <input type="hidden" name="fotoAtual" value="<?= $_POST['Foto'] ?? 'padrao.jfif' ?>">
                    <input class="form-control mb-3" type="file" name="foto" id="uploadImage" accept=".jpeg, .jpg, .png">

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
                        $projetosSelecionados = [];

                        if (isset($_POST['IdUsuario'])) {
                            // Pega os projetos que o usuário já selecionou
                            $stmt = $pdo->prepare("SELECT IdProjeto FROM tbInteresse WHERE IdUsuario = ? AND Valor = 1");
                            $stmt->execute([$_POST['IdUsuario']]);
                            $projetosSelecionados = $stmt->fetchAll(PDO::FETCH_COLUMN); // array com os IDs dos projetos selecionados
                        }

                        while ($dados = $busca->fetch(PDO::FETCH_ASSOC)) {
                            $nomeProjeto = htmlspecialchars($dados['NomeProjeto'], ENT_QUOTES, 'UTF-8');
                            $IdProjeto = $dados['IdProjeto'];
                            $checked = in_array($IdProjeto, $projetosSelecionados) ? 'checked' : '';

                            echo '<div class="checkbox-item">';
                            echo "<input type=\"checkbox\" name=\"projetos[]\" value=\"$IdProjeto\" id=\"$IdProjeto\" $checked>";
                            echo "<label for=\"$IdProjeto\">$nomeProjeto</label>";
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
                    <button type="submit" class="btn btn-primary">
                        <?= $modoEdicao ? 'Salvar alterações' : 'Cadastrar' ?>
                    </button>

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
                        <input type="number" name="NumPessoasReside" class="form-control" value="<?= $_POST['NumPessoasReside'] ?? '' ?>">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Com quem mora</label>
                        <select name="ComQuemMora" class="form-select">
                            <option value="">Selecione</option>
                            <?php
                            $opcoes = ["Sozinho", "Família nuclear", "Parentes", "Outros"];
                            $valor = $_POST['ComQuemMora'] ?? '';
                            foreach ($opcoes as $op) {
                                $selected = ($valor == $op) ? 'selected' : '';
                                echo "<option value=\"$op\" $selected>$op</option>";
                            }
                            ?>
                        </select>

                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Dependentes sob responsabilidade</label>
                    <textarea name="DependentesResponsabilidade" class="form-control"><?= $_POST['DependentesResponsabilidade'] ?? '' ?></textarea>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Participa de programa social</label>
                        <input type="text" name="ParticipaProgramaSocial" class="form-control" value="<?= $_POST['ParticipaProgramaSocial'] ?? '' ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Renda mensal (R$)</label>
                        <input type="number" step="0.01" name="RendaMensal" class="form-control" value="<?= $_POST['RendaMensal'] ?? '' ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Renda familiar (R$)</label>
                        <input type="number" step="0.01" name="RendaFamiliar" class="form-control" value="<?= $_POST['RendaFamiliar'] ?? '' ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Outros projetos sociais (quais e onde)</label>
                    <textarea name="BenefOutroProjeto" class="form-control"><?= $_POST['BenefOutroProjeto'] ?? '' ?></textarea>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Situação de moradia</label>
                        <select name="SituacaoMoradia" class="form-select">
                            <option value="">Selecione</option>
                            <?php
                            $opcoes = ["Própria", "Alugada", "Cedida", "Ocupação / Invasão", "Outros"];
                            $valor = $_POST['SituacaoMoradia'] ?? '';
                            foreach ($opcoes as $op) {
                                $selected = ($valor == $op) ? 'selected' : '';
                                echo "<option value=\"$op\" $selected>$op</option>";
                            }
                            ?>
                        </select>

                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tipo da construção</label>
                        <select name="TipoConstrucao" class="form-select">
                            <option value="">Selecione</option>
                            <?php
                            $opcoes = ["Alvenaria", "Madeira", "Mista"];
                            $valor = $_POST['TipoConstrucao'] ?? '';
                            foreach ($opcoes as $op) {
                                $selected = ($valor == $op) ? 'selected' : '';
                                echo "<option value=\"$op\" $selected>$op</option>";
                            }
                            ?>
                        </select>

                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Abastecimento de água</label>
                        <select name="AbastecimentoAgua" class="form-select">
                            <option value="">Selecione</option>
                            <?php
                            $opcoes = ["Rede pública", "Poço", "Outro"];
                            $valor = $_POST['AbastecimentoAgua'] ?? '';
                            foreach ($opcoes as $op) {
                                $selected = ($valor == $op) ? 'selected' : '';
                                echo "<option value=\"$op\" $selected>$op</option>";
                            }
                            ?>
                        </select>

                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Esgotamento sanitário</label>
                        <select name="EsgotamentoSanitario" class="form-select">
                            <option value="">Selecione</option>
                            <?php
                            $opcoes = ["Rede pública", "Fossa séptica", "Céu aberto"];
                            $valor = $_POST['EsgotamentoSanitario'] ?? '';
                            foreach ($opcoes as $op) {
                                $selected = ($valor == $op) ? 'selected' : '';
                                echo "<option value=\"$op\" $selected>$op</option>";
                            }
                            ?>
                        </select>

                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Rede elétrica?</label>
                        <select name="PossuiRedeEletrica" class="form-select">
                            <option value="">Selecione</option>
                            <?php
                            $opcoes = ["1" => "Sim", "0" => "Não"];
                            $valor = $_POST['PossuiRedeEletrica'] ?? '';
                            foreach ($opcoes as $val => $label) {
                                $selected = ($valor == $val) ? 'selected' : '';
                                echo "<option value=\"$val\" $selected>$label</option>";
                            }
                            ?>
                        </select>

                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Iluminação pública?</label>

                        <select name="PossuiIluminacaoPublica" class="form-select">
                            <option value="">Selecione</option>
                            <?php
                            $opcoes = ["1" => "Sim", "0" => "Não"];
                            $valor = $_POST['PossuiIluminacaoPublica'] ?? '';
                            foreach ($opcoes as $val => $label) {
                                $selected = ($valor == $val) ? 'selected' : '';
                                echo "<option value=\"$val\" $selected>$label</option>";
                            }
                            ?>
                        </select>

                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Transporte utilizado</label>
                        <input type="text" name="TransporteUtilizado" class="form-control" value="<?= $_POST['TransporteUtilizado'] ?? '' ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tem cuidador?</label>
                        <select name="TemCuidador" class="form-select">
                            <option value="">Selecione</option>
                            <?php
                            $opcoes = ["1" => "Sim", "0" => "Não"];
                            $valor = $_POST['TemCuidador'] ?? '';
                            foreach ($opcoes as $val => $label) {
                                $selected = ($valor == $val) ? 'selected' : '';
                                echo "<option value=\"$val\" $selected>$label</option>";
                            }
                            ?>
                        </select>

                        <input type="text" name="NomeContatoCuidador" placeholder="Nome e contato do cuidador" class="form-control mt-2" value="<?= $_POST['NomeContatoCuidador'] ?? '' ?>">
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
                            <?php
                            $opcoes = ["1" => "Sim", "0" => "Não"];
                            $valor = $_POST['AcompanhamentoMedico'] ?? '';
                            foreach ($opcoes as $val => $label) {
                                $selected = ($valor == $val) ? 'selected' : '';
                                echo "<option value=\"$val\" $selected>$label</option>";
                            }
                            ?>
                        </select>

                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Motivo / Especialidade</label>
                        <input type="text" name="MotivoAcompanhamento" class="form-control" value="<?= $_POST['MotivoAcompanhamento'] ?? '' ?>">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Uso contínuo de medicamentos?</label>
                        <select name="UsoMedicamentos" class="form-select">
                            <option value="">Selecione</option>
                            <?php
                            $opcoes = ["1" => "Sim", "0" => "Não"];
                            $valor = $_POST['UsoMedicamentos'] ?? '';
                            foreach ($opcoes as $val => $label) {
                                $selected = ($valor == $val) ? 'selected' : '';
                                echo "<option value=\"$val\" $selected>$label</option>";
                            }
                            ?>
                        </select>

                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Quais?</label>
                        <input type="text" name="QuaisMedicamentos" class="form-control" value="<?= $_POST['QuaisMedicamentos'] ?? '' ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Doença crônica diagnosticada</label>
                    <input type="text" name="DoencaCronica" class="form-control" value="<?= $_POST['DoencaCronica'] ?? '' ?>">
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Já realizou cirurgia?</label>
                        <select name="CirurgiaRealizada" class="form-select">
                            <option value="">Selecione</option>
                            <?php
                            $opcoes = ["1" => "Sim", "0" => "Não"];
                            $valor = $_POST['CirurgiaRealizada'] ?? '';
                            foreach ($opcoes as $val => $label) {
                                $selected = ($valor == $val) ? 'selected' : '';
                                echo "<option value=\"$val\" $selected>$label</option>";
                            }
                            ?>
                        </select>

                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Qual / Quando?</label>
                        <input type="text" name="QualCirurgiaQuando" class="form-control" value="<?= $_POST['QualCirurgiaQuando'] ?? '' ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Limitações físicas / locomoção</label>
                    <input type="text" name="LimitacoesLocomocao" class="form-control" value="<?= $_POST['LimitacoesLocomocao'] ?? '' ?>">
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Já fez fisioterapia?</label>
                        <select name="TratamentoFisioterapia" class="form-select">
                            <option value="">Selecione</option>
                            <?php
                            $opcoes = ["1" => "Sim", "0" => "Não"];
                            $valor = $_POST['TratamentoFisioterapia'] ?? '';
                            foreach ($opcoes as $val => $label) {
                                $selected = ($valor == $val) ? 'selected' : '';
                                echo "<option value=\"$val\" $selected>$label</option>";
                            }
                            ?>
                        </select>

                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Motivo</label>
                        <input type="text" name="MotivoFisioterapia" class="form-control" value="<?= $_POST['MotivoFisioterapia'] ?? '' ?>">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Pratica atividade física?</label>
                        <select name="PraticaAtividadeFisica" class="form-select">
                            <option value="">Selecione</option>
                            <?php
                            $opcoes = ["1" => "Sim", "0" => "Não"];
                            $valor = $_POST['PraticaAtividadeFisica'] ?? '';
                            foreach ($opcoes as $val => $label) {
                                $selected = ($valor == $val) ? 'selected' : '';
                                echo "<option value=\"$val\" $selected>$label</option>";
                            }
                            ?>
                        </select>

                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Qual / Frequência</label>
                        <input type="text" name="TipoFrequenciaAtividade" class="form-control" value="<?= $_POST['TipoFrequenciaAtividade'] ?? '' ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Recomendação médica para evitar esforço físico?</label>
                    <select name="RecomendacaoEsforcoFisico" class="form-select">
                        <option value="">Selecione</option>
                        <?php
                        $opcoes = ["1" => "Sim", "0" => "Não"];
                        $valor = $_POST['RecomendacaoEsforcoFisico'] ?? '';
                        foreach ($opcoes as $val => $label) {
                            $selected = ($valor == $val) ? 'selected' : '';
                            echo "<option value=\"$val\" $selected>$label</option>";
                        }
                        ?>
                    </select>

                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">É fumante?</label>
                        <select name="Fumante" class="form-select">
                            <option value="">Selecione</option>
                            <?php
                            $opcoes = ["1" => "Sim", "0" => "Não"];
                            $valor = $_POST['Fumante'] ?? '';
                            foreach ($opcoes as $val => $label) {
                                $selected = ($valor == $val) ? 'selected' : '';
                                echo "<option value=\"$val\" $selected>$label</option>";
                            }
                            ?>
                        </select>

                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Há quanto tempo?</label>
                        <input type="text" name="TempoFumante" class="form-control" value="<?= $_POST['TempoFumante'] ?? '' ?>">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Usa bebidas alcoólicas?</label>
                        <select name="BebidaAlcoolica" class="form-select">
                            <option value="">Selecione</option>
                            <?php
                            $opcoes = ["1" => "Sim", "0" => "Não"];
                            $valor = $_POST['BebidaAlcoolica'] ?? '';
                            foreach ($opcoes as $val => $label) {
                                $selected = ($valor == $val) ? 'selected' : '';
                                echo "<option value=\"$val\" $selected>$label</option>";
                            }
                            ?>
                        </select>

                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Frequência</label>
                        <input type="text" name="FrequenciaAlcool" class="form-control" value="<?= $_POST['FrequenciaAlcool'] ?? '' ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Histórico familiar de doenças</label>
                    <textarea name="HistoricoFamiliarDoencas" class="form-control"><?= $_POST['HistoricoFamiliarDoencas'] ?? '' ?></textarea>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Alergia a medicamentos?</label>
                        <select name="AlergiaMedicamento" class="form-select">
                            <option value="">Selecione</option>
                            <?php
                            $opcoes = ["1" => "Sim", "0" => "Não"];
                            $valor = $_POST['AlergiaMedicamento'] ?? '';
                            foreach ($opcoes as $val => $label) {
                                $selected = ($valor == $val) ? 'selected' : '';
                                echo "<option value=\"$val\" $selected>$label</option>";
                            }
                            ?>
                        </select>

                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Quais?</label>
                        <input type="text" name="QuaisAlergias" class="form-control" value="<?= $_POST['QuaisAlergias'] ?? '' ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Observações adicionais de saúde</label>
                    <textarea name="ObsSaude" class="form-control"><?= $_POST['ObsSaude'] ?? '' ?></textarea>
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
                        <input type="text" class="form-control" id="CPF" name="CPF" value="<?= $cpf ?>" <?= $modoEdicao ? '' : 'readonly' ?> autocomplete="off">
                    </div>
                    <div class="col-6">
                        <label for="Identidade" class="form-label">Identidade</label>
                        <input type="text" class="form-control" id="Identidade" name="Identidade" value="<?= $_POST['Identidade'] ?? '' ?>" autocomplete="off">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-12">
                        <label for="NIS" class="form-label">NIS</label>
                        <input type="text" class="form-control" id="NIS" name="NIS" value="<?= $_POST['NIS'] ?? '' ?>" autocomplete="off">
                    </div>
                </div>
                <br>
                <h5>INFORMAÇÕES ADICIONAIS</h5>
                <hr class="close-hr"><br>
                <div class="row mb-3">
                    <div class="col-12">
                        <label for="Email" class="form-label">E-mail</label>
                        <input type="mail" class="form-control" id="Email" name="Email" value="<?= $_POST['Email'] ?? '' ?>" autocomplete="off">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="Escolaridade" class="form-label">Escolaridade</label>
                        <select class="form-select" aria-label="Selecione sua Escolaridade" id="Escolaridade" name="Escolaridade">
                            <?php
                            $opcoesEscolaridade = [
                                "Sem educação",
                                "Fundamental incompleto",
                                "Fundamental completo",
                                "Médio incompleto",
                                "Médio completo",
                                "Superior incompleto",
                                "Superior completo"
                            ];
                            $escolaridadeSelecionada = $_POST['Escolaridade'] ?? 'Fundamental incompleto'; // valor padrão
                            foreach ($opcoesEscolaridade as $escolaridade) {
                                $selected = ($escolaridade === $escolaridadeSelecionada) ? 'selected' : '';
                                echo "<option value=\"$escolaridade\" $selected>$escolaridade</option>";
                            }
                            ?>
                        </select>

                    </div>
                    <div class="col-6">
                        <label for="EstadoCivil" class="form-label">Estado civil</label>
                        <select class="form-select" aria-label="Selecione seu estado civil" id="EstadoCivil" name="EstadoCivil">
                            <?php
                            $opcoesEstadoCivil = [
                                "Solteiro",
                                "Casado",
                                "Separado",
                                "Viúvo",
                                "União estável",
                                "Outro"
                            ];
                            $estadoCivilSelecionado = $_POST['EstadoCivil'] ?? 'Solteiro'; // valor padrão
                            foreach ($opcoesEstadoCivil as $estadoCivil) {
                                $selected = ($estadoCivil === $estadoCivilSelecionado) ? 'selected' : '';
                                echo "<option value=\"$estadoCivil\" $selected>$estadoCivil</option>";
                            }
                            ?>
                        </select>

                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-12">
                        <label for="Profissao" class="form-label">Profissão</label>
                        <input type="text" class="form-control" id="Profissao" name="Profissao" value="<?= $_POST['Profissao'] ?? '' ?>" autocomplete="off">
                    </div>
                </div>
                <br>
                <h5>RESPONSÁVEIS</h5>
                <hr class="close-hr"><br>
                <div class="mb-3">
                    <label for="NomeResp1" class="form-label">Nome do responsável 1</label>
                    <input type="text" class="form-control" id="NomeResp1" name="NomeResp1" value="<?= $_POST['NomeResp1'] ?? '' ?>" autocomplete="off">
                </div>
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="Parentesco" class="form-label">Parentesco</label>
                        <select class="form-select" aria-label="Parentesco" id="Parentesco" name="Parentesco">
                            <?php
                            $opcoesParentesco = [
                                "" => "", // opção vazia
                                "Mãe" => "Mãe",
                                "Pai" => "Pai",
                                "Avô/Avó" => "Avô/Avó",
                                "Madrasta" => "Madrasta",
                                "Padrasto" => "Padrasto",
                                "Cuidador" => "Cuidador",
                                "Outro" => "Outro"
                            ];
                            $parentescoSelecionado = $_POST['Parentesco'] ?? '';
                            foreach ($opcoesParentesco as $valor => $label) {
                                $selected = ($valor === $parentescoSelecionado) ? 'selected' : '';
                                echo "<option value=\"$valor\" $selected>$label</option>";
                            }
                            ?>
                        </select>

                    </div>
                    <div class="col-6">
                        <label for="CpfResp1" class="form-label">CPF</label>
                        <input type="text" class="form-control" id="CpfResp1" name="CpfResp1" value="<?= $_POST['CpfResp1'] ?? '' ?>" autocomplete="off">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="WhatsAppResp1" class="form-label">WhatsApp</label>
                        <input type="text" class="form-control" id="WhatsAppResp1" name="WhatsAppResp1" value="<?= $_POST['WhatsAppResp1'] ?? '' ?>" autocomplete="off">
                    </div>
                    <div class="col-6">
                        <label for="TelefoneResp1" class="form-label">Telefone</label>
                        <input type="text" class="form-control" id="TelefoneResp1" name="TelefoneResp1" value="<?= $_POST['TelefoneResp1'] ?? '' ?>" autocomplete="off">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-12">
                        <label for="NomeResp2" class="form-label">Nome do responsável 2</label>
                        <input type="text" class="form-control" id="NomeResp2" name="NomeResp2" value="<?= $_POST['NomeResp2'] ?? '' ?>" autocomplete="off">
                    </div>
                </div>
                <br>
                <h5>OUTROS</h5>
                <hr class="close-hr"><br>
                <div class="mb-3">
                    <label for="Obs" class="form-label">Observação</label>
                    <textarea rows="5" class="form-control" aria-label="Observações" id="Obs" name="Obs" autocomplete="off"><?= $_POST['Obs'] ?? '' ?></textarea>
                </div>
                <div style="text-align: right;">
                    <button type="submit" class="btn btn-primary">
                        <?= $modoEdicao ? 'Salvar alterações' : 'Cadastrar' ?>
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

</body>

</html>
<!-- Importação do Jquery Mask -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.12/jquery.mask.min.js"></script>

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
<script type="text/javascript">
    $("#Telefone, #TelefoneResp1, #WhatsApp, #WhatsAppResp1").mask("(00) 0.0000-0000");
    $('.time').mask('00:00:00');
    $('.date_time').mask('00/00/0000 00:00:00');
    $('.cep').mask('00000-000');
    $('.phone').mask('0000-0000');
    $('.phone_with_ddd').mask('(00) 0000-0000');
    $('.phone_us').mask('(000) 000-0000');
    $('.mixed').mask('AAA 000-S0S');
    $('#CPF, #CpfResp1, #cpfInput').mask('000.000.000-00', {
        reverse: true
    });
    // $('.cnpj').mask('00.000.000/0000-00', {
    //     reverse: true
    // });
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