<?php
session_set_cookie_params(['httponly' => true]);
session_start();
session_regenerate_id(true);
date_default_timezone_set('America/Sao_Paulo');

if (!isset($_SESSION['BASE_PATH']) || !isset($_SESSION['BASE_URL'])) {
    $redirect_url = urlencode($_SERVER['REQUEST_URI']);
    header("Location:" . dirname($_SERVER['SERVER_NAME']) . "/../../login.php?redirect=$redirect_url");
    exit();
}

// require_once $_SESSION['BASE_PATH'] . '/checa-token.php';
require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php';

$idPagina = $_POST['IdPagina'] ?? null;
$pagina = null;

if ($idPagina) {
    $stmt = $pdo->prepare("SELECT * FROM tbPaginas WHERE IdPagina = ?");
    $stmt->execute([$idPagina]);
    $pagina = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <?php require_once $_SESSION['BASE_PATH'] . '/template/header.php'; ?>
    <link rel="stylesheet" href="<?php echo $_SESSION['BASE_URL']; ?>/assets/css/overlayNotifica.css">
    <script src="<?php echo $_SESSION['BASE_URL']; ?>/assets/js/overlayNotifica.js"></script>
</head>

<body>
    <div class="wrapper">
        <?php require_once $_SESSION['BASE_PATH'] . '/template/menu.php'; ?>
        <div class="main">
            <?php require_once $_SESSION['BASE_PATH'] . '/template/topo.php'; ?>
            <main class="content">
                <div class="container-fluid p-0">
                    <h1 class="h3 mb-3">Gerenciar Páginas do Sistema</h1>

                    <?php
                    if (isset($_GET['msg'])) {
                        echo "<div class='alert alert-success'>" . urldecode($_GET['msg']) . "</div>";
                    } elseif (isset($_GET['erro'])) {
                        echo "<div class='alert alert-danger'>" . urldecode($_GET['erro']) . "</div>";
                    }
                    ?>

                    <div class="card mb-4">
                        <div class="card-body">
                            <form action="salvarPagina.php" method="post" onsubmit="mostrarOverlay({mensagem: 'Salvando dados...', carregando: true})">
                                <input type="hidden" name="IdPagina" value="<?php echo $pagina['IdPagina'] ?? ''; ?>">
                                <div class="mb-3">
                                    <label for="NomePagina" class="form-label">Nome da Página</label>
                                    <input type="text" class="form-control" id="NomePagina" name="NomePagina" value="<?php echo htmlspecialchars($pagina['NomePagina'] ?? ''); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="DescricaoPagina" class="form-label">Descrição da Página</label>
                                    <textarea class="form-control" id="DescricaoPagina" name="DescricaoPagina" rows="2"><?php echo htmlspecialchars($pagina['DescricaoPagina'] ?? ''); ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="TipoApp" class="form-label">Grupo de funcionalidade (se não definir, irá para grupo Outros)</label>
                                    <textarea class="form-control" id="TipoApp" name="TipoApp" rows="2"><?php echo htmlspecialchars($pagina['TipoApp'] ?? ''); ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="ArquivoPHP" class="form-label">Arquivo PHP</label>
                                    <input type="text" class="form-control" id="ArquivoPHP" name="ArquivoPHP" value="<?php echo htmlspecialchars($pagina['ArquivoPHP'] ?? ''); ?>" required>
                                </div>
                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary">Salvar</button>
                                    <a href="formPagina.php" class="btn btn-secondary">Cancelar</a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h5>Páginas Cadastradas</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Nome</th>
                                            <th>Descrição</th>
                                            <th>Grupo</th>
                                            <th>Arquivo PHP</th>
                                            <th style="width: 120px;">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $paginas = $pdo->query("SELECT * FROM tbPaginas ORDER BY NomePagina ASC")->fetchAll(PDO::FETCH_ASSOC);
                                        foreach ($paginas as $p) {
                                            echo "<tr>
                                                    <td>{$p['IdPagina']}</td>
                                                    <td>{$p['NomePagina']}</td>
                                                    <td>{$p['DescricaoPagina']}</td>
                                                    <td>{$p['TipoApp']}</td>
                                                    <td>{$p['ArquivoPHP']}</td>
                                                    <td>
                                                        <button class='btn btn-warning btn-sm' onclick='alterarPagina({$p['IdPagina']})' title='Editar'>
                                                            <i class='fa fa-pen' data-feather='edit-3'></i>
                                                        </button>
                                                        <form method='post' action='excluirPagina.php' onsubmit=\"return confirm('Tem certeza que deseja excluir esta página?')\" style='display:inline-block'>
                                                            <input type='hidden' name='id' value='{$p['IdPagina']}'>
                                                            <button class='btn btn-danger btn-sm' title='Excluir'>
                                                                <i class='fa fa-trash' data-feather='trash-2'></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>";
                                        }
                                        ?>
                                    </tbody>

                                </table>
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

    <div id="overlayLoading" style="display: none;">
        <div class="overlay-bg"></div>
        <div class="overlay-content" id="overlayContent">
            <div class="spinner-border text-primary" role="status" id="overlaySpinner">
                <span class="visually-hidden">Carregando...</span>
            </div>
            <p class="mt-2" id="overlayText">Salvando dados...</p>
            <button id="overlayBtnOk" class="btn btn-primary mt-3" style="display: none;">OK</button>
        </div>
    </div>
    <script src="https://unpkg.com/feather-icons"></script>
    <script>
        feather.replace();

        function alterarPagina(id) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'formPaginas.php';

            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'IdPagina';
            input.value = id;

            form.appendChild(input);
            document.body.appendChild(form);
            form.submit();
        }
    </script>

</body>

</html>