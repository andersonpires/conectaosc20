<?php
date_default_timezone_set('America/Sao_Paulo');
require_once __DIR__ . '/../../conectabd/conexao.php'; // Ajuste o caminho se necessário
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public-form.css">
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

        <div class="main">
            <script src="/assets/js/app.js"></script>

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
                    <form action="cadBeneficiario_publico.php" id="formulario" enctype="multipart/form-data" method="post">
                        <h1 class="h3 mb-3">DADOS DE INSCRIÇÃO</h1>
                        <div class="col-11">
                            <div class="card shadow-lg">
                                <div class="card-body">
                                    <h5>OBRIGATÓRIOS</h5>
                                    <hr class="close-hr">
                                    <div class="row mb-3">
                                        <div class="mb-3 col-12">
                                            <label for="Nome" class="form-label">Nome*</label>
                                            <input type="text" class="form-control" id="Nome" name="Nome" required autocomplete="off">
                                            <input type="hidden" name="Colaborador" value="0">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="mb-3 col-8">
                                            <label for="CPF" class="form-label">CPF</label>
                                            <input type="text" class="form-control" id="CPF" name="CPF" autocomplete="off">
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
                                        <div class="mb-3">
                                        <label for="Obs" class="form-label">Fale o que desejar</label>
                                        <textarea rows="5" class="form-control" aria-label="Observações" id="Obs" name="Obs" autocomplete="off"></textarea>
                                    </div>
                                    </div>
                                    <?php
                                    require_once __DIR__ . '/../../conectabd/conexao.php';
                                    $sql = "SELECT * FROM tbProjeto ORDER BY NomeProjeto ASC";
                                    $busca = $pdo->query($sql);
                                    if ($busca && $busca->rowCount() > 0) {
                                    ?>
                                        <br>
                                        <div class="text-center mb3">
                                            <p class="text-center">QUAIS PROJETOS MAIS TE INTERESSAM:</p>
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
                    </form>

                </div>
            </main>

            <footer class="footer">
            </footer>
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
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