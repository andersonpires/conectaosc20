<?php
// Inicialização da sessão e configuração de timezone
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
require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php';
?>
<!-- Codigo padrao da página -->
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <?php
    require_once $_SESSION['BASE_PATH'] . '/template/header.php';
    ?>
    <style>
        .img-cover {
            object-fit: cover;
            object-position: center;
        }
    </style>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
</head>
<script src="//code.jquery.com/jquery-3.2.1.min.js"></script>
<script src="<?php echo $_SESSION['BASE_URL']; ?>/assets/js/app.js"></script>
<script>
    // Inicializa os ícones do Feather após carregar a página
    feather.replace();
</script>

<body>
    <div class="wrapper">
        <?php
        require_once $_SESSION['BASE_PATH'] . '/template/menu.php';

        ?>

        <div class="main">
            <?php
            require_once $_SESSION['BASE_PATH'] . '/template/topo.php';

            // Adicionando lógica no início para verificar o POST com IdColaborador
            $IdColaborador = $_SESSION['Cod'];

            // Preparar e executar o SELECT usando PDO
            $stmt = $pdo->prepare("SELECT * FROM tbUser WHERE IdColaborador = :IdColaborador");
            $stmt->bindParam(":IdColaborador", $IdColaborador, PDO::PARAM_INT);
            $stmt->execute();

            // Capturar os dados do colaborador
            $colaborador = $stmt->fetch(PDO::FETCH_ASSOC);

            ?>
            <main class="content">
                <div class="container-fluid p-0">

                    <div class="mb-3">
                        <h1 class="h3 d-inline align-middle">Perfil</h1>
                    </div>
                    <div class="row">
                        <div class="col-md-4 col-xl-3">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Detalhes do perfil</h5>
                                </div>
                                <div class="card-body text-center">
                                    <img src="<?php echo $_SESSION['BASE_URL']; ?>/assets/img/fotos/<?php echo $colaborador['Foto']; ?>" alt="<?php echo $NomeColaborador; ?>" class="rounded-circle img-cover mb-2" width="128" height="128" />
                                    <h5 class="card-title mb-0"><?php echo $NomeColaborador; ?></h5>
                                    <div class="text-muted mb-2"><?php echo htmlspecialchars($colaborador['Trabalho']); ?></div>
                                </div>
                                <hr class="my-0" />
                                <div class="card-body">
                                    <h5 class="h6 card-title">Competências</h5>
                                    <a href="#" class="badge bg-primary me-1 my-1">Projetos</a>
                                    <a href="#" class="badge bg-primary me-1 my-1">Comunicação</a>
                                    <a href="#" class="badge bg-primary me-1 my-1">Eventos</a>
                                    <a href="#" class="badge bg-primary me-1 my-1">Atendimento ao público</a>
                                    <a href="#" class="badge bg-primary me-1 my-1">Cadastro</a>
                                    <a href="#" class="badge bg-primary me-1 my-1">Gestão</a>
                                </div>
                                <hr class="my-0" />
                                <div class="card-body">
                                    <h5 class="h6 card-title">Sobre</h5>
                                    <ul class="list-unstyled mb-0">
                                        <li class="mb-1"><span data-feather="home" class="feather-sm me-1"></span> Mora em <a href="#"><?php echo htmlspecialchars($colaborador['CidadeEstado']); ?></a></li>

                                        <li class="mb-1"><span data-feather="briefcase" class="feather-sm me-1"></span> Trabalha como <a href="#"><?php echo htmlspecialchars($colaborador['Trabalho']); ?></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-8 col-xl-9">
                            <div class="card">
                                <div class="card-header">

                                    <h5 class="card-title mb-0">Dados do cadastro</h5>
                                </div>
                                <div class="card-body h-100">
                                    <div class="col-12">
                                        <div class="col-12">
                                            <div class="card">
                                                <div class="card-body">
                                                    <form action="alteraPerfil.php" enctype='multipart/form-data' method='post' onsubmit="return confirmSalvar()" ;>
                                                        <input type="hidden" name="IdColaborador" value="<?php echo htmlspecialchars($colaborador['IdColaborador']); ?>">
                                                        <div class="row mb-3">
                                                            <div class="col-5">
                                                                <label for="Nome" class="form-label">Nome</label>
                                                                <input type="text" class="form-control" id="Nome" name='Nome' value="<?php echo htmlspecialchars($colaborador['Nome']); ?>" autocomplete="off">
                                                            </div>
                                                            <div class="col-7">
                                                                <label for="Sobrenome" class="form-label">Sobrenome</label>
                                                                <input type="text" class="form-control" id="Sobrenome" name='Sobrenome' value="<?php echo htmlspecialchars($colaborador['Sobrenome']); ?>" autocomplete="off">
                                                            </div>
                                                        </div>

                                                        <div class="row mb-3">
                                                            <div class="col-7">
                                                                <label for="CPF" class="form-label">CPF</label>
                                                                <input type="text" class="form-control" id="CPF" name='CPF' value="<?php echo htmlspecialchars($colaborador['CPF']); ?>" readonly autocomplete="off">
                                                            </div>
                                                            <div class="col-5">
                                                                <label for="Tipo" class="form-label">Perfil</label>
                                                                <select class="form-select" aria-label="Selecione" id='Tipo' name='Tipo' disabled>
                                                                    <option value="Educador" <?php echo $colaborador['Tipo'] == 'Educador' ? 'selected' : ''; ?>>Educador</option>
                                                                    <option value="Geral" <?php echo $colaborador['Tipo'] == 'Geral' ? 'selected' : ''; ?>>Geral</option>
                                                                    <option value="Administrador" <?php echo $colaborador['Tipo'] == 'Administrador' ? 'selected' : ''; ?>>Administrador</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="row mb-3">
                                                            <div class="col-7">
                                                                <label for="Email" class="form-label">E-mail</label>
                                                                <input type="email" class="form-control" id="Email" name='Email' value="<?php echo htmlspecialchars($colaborador['Email']); ?>" required autocomplete="off">
                                                            </div>
                                                            <div class="col-5">
                                                                <label for="Senha" class="form-label">Senha</label>
                                                                <input type="text" class="form-control" id="Senha" name='Senha' autocomplete="off">
                                                            </div>
                                                        </div>
                                                        <div class="row mb-3">
                                                            <div class="col-5">
                                                                <label for="WhatsApp" class="form-label">WhatsApp</label>
                                                                <input type="text" class="form-control" id="WhatsApp" name='WhatsApp' value="<?php echo htmlspecialchars($colaborador['WhatsApp']); ?>" autocomplete="off">
                                                            </div>
                                                            <div class="col-4">
                                                                <label for="CidadeEstado" class="form-label">Mora em</label>
                                                                <input type="text" class="form-control" id="CidadeEstado" name='CidadeEstado' value="<?php echo htmlspecialchars($colaborador['CidadeEstado']); ?>" autocomplete="off">
                                                            </div>
                                                            <div class="col-3">
                                                                <label for="Trabalho" class="form-label">Trabalha como</label>
                                                                <input type="text" class="form-control" id="Trabalho" name='Trabalho' value="<?php echo htmlspecialchars($colaborador['Trabalho']); ?>" autocomplete="off">
                                                            </div>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="uploadImage" class="form-label">Foto colaborador</label>
                                                            <input class="form-control mb-3" type="file" name="foto" id="uploadImage" accept=".jpeg, .jpg, .png">
                                                            <input type="hidden" name="fotostring" id="fotostring" value="<?php echo htmlspecialchars($colaborador['Foto']); ?>">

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
                                                </div>
                                                <div style="text-align: right;">
                                                    <button type="submit" class="btn btn-primary">Salvar alterações</button>
                                                </div>
                                                </form>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
            </main>

            <footer class="footer">
                <?php require_once $_SESSION['BASE_PATH'] . '/template/footer.php' ?>
            </footer>
        </div>
    </div>
    <script src="<?php echo $_SESSION['BASE_URL']; ?>/assets/js/app.js"></script>
    <script>
        $(document).ready(function() {
            const urlParams = new URLSearchParams(window.location.search);
            const foco = urlParams.get('m');

            if (foco === 'mail') {
                $('#Email').focus();
            } else if (foco === 'ws') {
                $('#WhatsApp').focus();
            }
        });
    </script>

</body>

</html>

<!-- Script para ajustar foto -->
<script>
    const uploadImage = document.getElementById('uploadImage');
    const preview = document.getElementById('preview');
    const cropControls = document.getElementById('cropControls');
    const previewContainer = document.getElementById('previewContainer');
    let cropper;

    uploadImage.addEventListener('change', (event) => {
        const file = event.target.files[0];

        // Validar tipo de arquivo
        if (file && ['image/jpeg', 'image/png', 'image/jpg'].includes(file.type)) {
            const reader = new FileReader();
            reader.onload = (e) => {
                preview.src = e.target.result;
                preview.style.display = 'block';
                previewContainer.style.display = 'block';
                cropControls.style.display = 'block';

                if (cropper) cropper.destroy();
                cropper = new Cropper(preview, {
                    aspectRatio: 1, // Proporção ajustável
                    viewMode: 1,
                    ready() {
                        // Salvar automaticamente após inicialização
                        saveCroppedImage();
                    },
                    crop() {
                        // Salvar automaticamente em cada modificação
                        saveCroppedImage();
                    }
                });
            };
            reader.readAsDataURL(file);
        } else {
            alert("Por favor, envie apenas imagens no formato JPEG, JPG ou PNG.");
            uploadImage.value = ''; // Resetar campo de upload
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

                // Substituir o arquivo original no campo de upload
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(file);
                uploadImage.files = dataTransfer.files;

            }, "image/jpeg");
        }
    }
</script>

<!-- Mostrar preview da imagem apenas quando usuario selecionar algum arquivo -->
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
    function confirmSalvar() {
        return confirm("Após salvar as alterações, você precisará logar-se novamente!");
    }
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.12/jquery.mask.min.js"></script>
<script type="text/javascript">
    $("#Telefone, #WhatsApp").mask("(00) 0.0000-0000"); //000 000 0000 eua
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
    $('.money').mask('000.000.000.000.000,00', {
        reverse: true
    });
    $('#Valor').mask('000.000.000.000.000,00', {
        reverse: true
    });
    $('#valor').mask('000.000.000.000.000,00', {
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