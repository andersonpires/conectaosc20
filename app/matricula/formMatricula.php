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
require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <?php require_once $_SESSION['BASE_PATH'] . '/template/header.php'; ?>
    <style>
        /* Custom styles */
        .hover-container {
            display: inline-block;
            position: relative;
        }

        .hover-img {
            transition: transform 0.3s ease;
        }

        .hover-container:hover .hover-img {
            transform: scale(8);
            z-index: 1;
            position: absolute;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <?php require_once $_SESSION['BASE_PATH'] . '/template/menu.php'; ?>
        <div class="main">
            <?php require_once $_SESSION['BASE_PATH'] . '/template/topo.php'; ?>
            <script src="<?php echo $_SESSION['BASE_URL']; ?>/assets/js/app.js"></script>
            <script src="https://npmcdn.com/flatpickr/dist/flatpickr.min.js"></script>
            <script src="https://npmcdn.com/flatpickr/dist/l10n/pt.js"></script>
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    var date = new Date(Date.now() - 0 * 24 * 60 * 60 * 1000);
                    var defaultDate = date.getUTCFullYear() + "-" + (date.getUTCMonth() + 1) + "-" + date.getDate();
                    localStorage.setItem("diaSelecionado", formatDate(defaultDate));

                    function formatDate(dateStr) {
                        const date = new Date(dateStr);
                        const day = date.getDate().toString().padStart(2, "0");
                        const month = (date.getMonth() + 1).toString().padStart(2, "0");
                        const year = date.getFullYear();
                        return `${year}-${month}-${day}`;
                    }
                    document.getElementById("datetimepicker-dashboard").flatpickr({
                        locale: "pt",
                        inline: true,
                        prevArrow: "<span title=\"Mês anterior\">&laquo;</span>",
                        nextArrow: "<span title=\"Próximo mês\">&raquo;</span>",
                        defaultDate: defaultDate,
                        onChange: function(selectedDates, dateStr, instance) {
                            const selectedDay = selectedDates[0];
                            const diaSelecionado = formatDate(selectedDay);
                            // Update localStorage with the selected date
                            localStorage.setItem("diaSelecionado", diaSelecionado);
                        }

                    });
                });
            </script>
            <main class="content">
                <div class="container-fluid p-0">

                    <div class="mb-3">
                        <h1 class="h3 d-inline align-middle" id="titulo">Verifique os alunos e selecione o curso</h1>
                    </div>
                    <div class="row">
                        <div class="col-md-4 col-xl-3">
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h5 class="h6 card-title">Alunos</h5>
                                    <ul class="list-unstyled mb-0">
                                        <?php
                                        // Verifica se os dados foram enviados via POST
                                        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                                            if (isset($_POST['checkbox']) && is_array($_POST['checkbox']) && count($_POST['checkbox']) > 1) {
                                                $IdsBeneficiarios = implode(',', ($_POST['checkbox']));
                                                $TotalBenSelecionados = count($_POST['checkbox']);
                                                $sql = "SELECT * FROM tbAluno WHERE IdUsuario IN ($IdsBeneficiarios) ORDER BY Nome ASC";
                                                $jsonDados = json_encode($IdsBeneficiarios);
                                            } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
                                                // Verifica se o array de checkboxes existe e não está vazio
                                                if (isset($_POST['checkbox']) && is_array($_POST['checkbox']) && count($_POST['checkbox']) == 1) {
                                                    // Aqui você pode processar cada valor enviado | Por exemplo, você pode salvar em um banco de dados ou realizar outra ação necessária
                                                    foreach ($_POST['checkbox'] as $idDoacao) {
                                                        $IdsBeneficiarios = $idDoacao;
                                                    }
                                                    $TotalBenSelecionados = '1';
                                                    $sql = "SELECT * FROM tbAluno WHERE IdUsuario = $IdsBeneficiarios ORDER BY Nome ASC";
                                                    $jsonDados = json_encode($IdsBeneficiarios);
                                                }
                                            }
                                        } else {
                                            // Se o script foi acessado sem um método POST, por exemplo, diretamente pela URL
                                            echo "Método inválido. Por favor, envie os dados via POST.";
                                        }
                                        $busca = $pdo->query($sql);

                                        while ($dados = $busca->fetch(PDO::FETCH_ASSOC)) {
                                            $Foto = $dados['Foto'];
                                            $Nome = $dados['Nome'];
                                        ?>
                                            <li class="mb-1 hover-container"> <span>
                                                    <img src="<?php echo $_SESSION['BASE_URL']; ?>/assets/img/fotos/<?php echo $Foto ?>" class="rounded-circle img-cover hover-img" width='20px' height='20px'>
                                                </span> <?php echo $Nome ?></li>
                                            <p></p>
                                        <?php } ?>
                                    </ul>
                                </div>
                                <!-- <hr class="my-0" /> -->
                                <div class="card-body">
                                    <h5 class="h6 card-title">Total de pessoas à matricular</h5>
                                    <ul class="list-unstyled mb-0">
                                        <li class="mb-1"><?php echo $TotalBenSelecionados ?> pessoa(s)</li>
                                    </ul>
                                </div>
                                <hr class="my-0" />
                                <div class="card-body">
                                    <div class="order-xxl-1"> <!-- col-12 col-md-6 col-xxl-3 d-flex order-1  -->
                                        <div class="card flex-fill">
                                            <div class="card-header">
                                                <h5 class="card-title mb-0">Selecione a data da matrícula:</h5>
                                            </div>
                                            <div class="card-body d-flex">
                                                <div class="align-self-center w-100">
                                                    <div class="chart">
                                                        <div id="datetimepicker-dashboard"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-9">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Cursos</h5>
                                </div>
                                <div class="card-body" id="containerDIV">
                                    <div class="d-flex align-items-start" id="dynamicDiv">
                                        <div class="row mb-3 col-12">
                                            <div class="form-group col-7">
                                                <label for="NomeCurso" class="form-label">Cursos</label>
                                                <select class="form-select" aria-label="Default select example" id="NomeCurso" name="NNomeCurso">
                                                    <option selected>Selecione o curso</option>
                                                    <?php
                                                    $sql = "SELECT * FROM tbCurso";
                                                    $busca2 = $pdo->query($sql);
                                                    while ($dados = $busca2->fetch(PDO::FETCH_ASSOC)) {
                                                        $IdCurso = $dados['IdCurso'];
                                                        $NomeCurso = $dados['NomeCurso'];
                                                    ?>
                                                        <option value="<?php echo $IdCurso ?>">
                                                            <?php echo $NomeCurso ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="col-5">
                                                <label for="NNomeTurma" class="form-label">Turma</label>
                                                <select class="form-select" aria-label="Default select example" id="NNomeTurma" name="NNomeTurma" disabled>
                                                    <option selected>Selecione a turma</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-grid">
                                    <button type="button" class="btn btn-primary mb-3" id="SalvarMatriculas">Efetuar matrícula(s)</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </main>
            <footer class="footer">
                <?php require_once $_SESSION['BASE_PATH'] . '/template/footer.php'; ?>
            </footer>
        </div>
    </div>

    <script>
        function addInput() {
            // Adicione seu código aqui
            const divOriginal = document.querySelector("#dynamicDiv");
            const divClonada = divOriginal.cloneNode(true);
            divClonada.id = `dynamicDiv-${Date.now()}`;

            const selectClonado = divClonada.querySelector("select");
            selectClonado.id = `NomeCurso-${Date.now()}`;

            const selectClonado2 = divClonada.querySelector("select");
            selectClonado.id = `Turma-${Date.now()}`;

            const buttonClonado = divClonada.querySelector("button");
            buttonClonado.id = `bnt-${Date.now()}`;

            const container = document.querySelector("#containerDIV");
            container.appendChild(divClonada);

            document.getElementById(buttonClonado.id).addEventListener("click", function() {
                // Remove div filha criada dinamicamente
                const div = document.getElementById(divClonada.id);
                div.parentNode.removeChild(div);
            });
        }
    </script>
    <!-- <script>
        document.getElementById("btn-original").addEventListener("click", function() {
            alert('Você não pode deletar a primeira matrícula!');
        });
    </script> -->

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const selectTurma = document.getElementById("NNomeTurma");
            selectTurma.disabled = true;

            const selectCurso = document.getElementById("NomeCurso");
            selectCurso.addEventListener("change", function() {
                const cursoId = this.value;
                if (cursoId && cursoId !== "") {
                    selectTurma.innerHTML = "<option value=''>Selecione a turma</option>";
                    selectTurma.disabled = false;


                    // Fazer uma requisição para buscar as turmas
                    let enderecoget = "<?php echo $_SESSION['BASE_URL'] . '/get/getTurmas.php' ?>";
                    let todasTurmas = '0';
                    let bodyData = `IdCurso=${cursoId}`;
                    if (typeof todasTurmas !== 'undefined') {
                        bodyData += `&todasTurmas=${todasTurmas}`;
                    }
                    fetch(enderecoget, {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/x-www-form-urlencoded"
                            },
                            body: bodyData
                        })
                        .then(response => response.text())
                        .then(data => {
                            selectTurma.innerHTML = data; // Atualiza o select de turmas
                        })
                        .catch(error => {
                            console.error("Erro ao buscar turmas:", error);
                            selectTurma.innerHTML = "<option value=''>Erro ao carregar turmas</option>";
                        });
                } else {
                    selectTurma.disabled = true;
                    selectTurma.innerHTML = "<option value=''>Selecione a turma</option>";
                }
            });
        });
    </script>

    <script>
        document.getElementById("SalvarMatriculas").addEventListener("click", function() {
            // Ação após clicar no botão SalvarMatriculas
            // Verifica se existem itens não selecionados em algum select ou turmas não definidas em algum dos inputs
            let Verifselects = document.querySelectorAll('[name="NNomeCurso"]');
            let erroSelect = 0;
            let erroQuant = 0;
            for (let Verifselect of Verifselects) {
                // Verifica se há algum select sem escolha
                if (Verifselect.selectedOptions[0].value === '') {
                    erroSelect++;
                }
            };

            let VerifTurma = document.querySelectorAll('[name="NNomeTurma"]');
            for (let VerifQuantInput of VerifTurma) {
                // Verifica se há alguma turma sem escolha
                if (VerifQuantInput.selectedOptions[0].value === '') {
                    erroQuant++;
                }
            }

            if (erroSelect > 0 && erroQuant > 0) {
                alert("Você precisa escolher quais cursos à matricular e inserir a turma!");
            } else if (erroSelect > 0 && erroQuant == 0) {
                alert("Você precisa escolher cursos à matricular!");
            } else if (erroSelect == 0 && erroQuant > 0) {
                alert("Você precisa colocar a turma!");
            } else if (erroSelect == 0 && erroQuant == 0) {
                // Obter todos os selects com o nome "NNomeCurso"
                const selects = document.querySelectorAll('[name="NNomeCurso"]');
                // Array para armazenar os dados
                let cursosSelect = [];
                // Loop para iterar pelos cursos
                for (const select of selects) {
                    // Obter o ID do select
                    const idSelects = select.id;

                    // Obter o valor selecionado
                    let valor = select.selectedOptions[0].value;

                    // Adicionar um objeto ao array com os cursosSelect
                    cursosSelect.push({
                        //IdSelectNNomeCurso: idSelects,
                        IdCurso: valor
                    });
                }

                let turmasSelect = [];
                const Turmas = document.querySelectorAll('[name="NNomeTurma"]');
                // Loop para iterar pelas turmas
                for (const turma of Turmas) {
                    // Obter o ID do turma
                    const idTurmas = turma.id;

                    // Obter o valor selecionado
                    let valorTurma = turma.selectedOptions[0].value;

                    // Adicionar um objeto ao array com os dados
                    turmasSelect.push({
                        //IdSelectNNomeTurma: idTurmas,
                        IdTurma: valorTurma
                    });
                }

                const jsonDados = `<?php echo $jsonDados; ?>`;
                const IdBenRequest = JSON.parse(jsonDados);

                // Cria um form dinamicamente para enviar os dados
                const form = document.createElement('form'); // Cria o elemento form
                form.action = 'cadMatricula.php'; // Define o atributo action
                form.method = 'post'; // Define o atributo method

                // Adicionar campos ocultos para cursos
                const cursos = cursosSelect;
                const turmas = turmasSelect;
                const dataMatricula = localStorage.getItem("diaSelecionado");

                const CursoTurma = [];
                for (let i = 0; i < cursosSelect.length; i++) {
                    CursoTurma.push({
                        IdCurso: cursosSelect[i].IdCurso,
                        IdTurma: turmasSelect[i] ? turmasSelect[i].IdTurma : null // Certifique-se de que haja uma turma correspondente
                    });
                }

                for (let i = 0; i < CursoTurma.length; i++) {
                    const cursoTurma = CursoTurma[i];

                    // Adicionar campo oculto para IdCurso
                    const inputHiddenCurso = document.createElement('input');
                    inputHiddenCurso.type = 'hidden';
                    inputHiddenCurso.name = `CursoTurma[${i}][IdCurso]`;
                    inputHiddenCurso.value = cursoTurma.IdCurso;
                    form.appendChild(inputHiddenCurso);

                    // Adicionar campo oculto para IdTurma
                    if (cursoTurma.IdTurma !== null) {
                        const inputHiddenTurma = document.createElement('input');
                        inputHiddenTurma.type = 'hidden';
                        inputHiddenTurma.name = `CursoTurma[${i}][IdTurma]`;
                        inputHiddenTurma.value = cursoTurma.IdTurma;
                        form.appendChild(inputHiddenTurma);
                    }
                }


                const alunos = IdBenRequest.split(",");
                let codAluno = alunos;
                let qntAlunos = 0;
                for (let aluno of alunos) {
                    const codInput = document.createElement('input'); // Cria um novo elemento input
                    codInput.type = 'hidden'; // Define o tipo 
                    codInput.name = `codAluno[${qntAlunos}]`
                    codInput.value = aluno; // Define o valor 
                    form.appendChild(codInput); // Adiciona o input ao formulário
                    qntAlunos++;
                }

                const qntBenef = document.createElement('input'); // Cria um novo elemento input
                qntBenef.type = 'hidden'; // Define o tipo como hidden
                qntBenef.name = 'qntBenef'; // Define o nome do input
                qntBenef.value = qntAlunos; // Define o valor do input (a data da doação)
                form.appendChild(qntBenef); // Adiciona o input ao formulário

                const inputHidden = document.createElement('input'); // Cria um novo elemento input
                inputHidden.type = 'hidden'; // Define o tipo como hidden
                inputHidden.name = 'dataMatricula'; // Define o nome do input
                inputHidden.value = dataMatricula; // Define o valor do input (a data da doação)
                form.appendChild(inputHidden); // Adiciona o input ao formulário

                document.body.appendChild(form);
                form.submit();

            }
        });
    </script>

</body>

</html>