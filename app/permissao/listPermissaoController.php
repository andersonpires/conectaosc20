<?php
// listPermissaoController.php
session_start();
require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'erro', 'msg' => 'Requisição inválida. Apenas POST é permitido.']);
    exit;
}

$action = $_POST['action'] ?? '';

if ($action === 'listar') {
    try {
        $stmt = $pdo->query("SELECT IdPermissao, NomePermissao, Descricao FROM tbPermissao ORDER BY NomePermissao ASC");
        $permissoes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $dados = array_map(function ($item) {
            return [
                'id' => $item['IdPermissao'],
                'nome' => $item['NomePermissao'],
                'descricao' => $item['Descricao'],
            ];
        }, $permissoes);

        echo json_encode(['status' => 'ok', 'dados' => $dados]);
    } catch (Exception $e) {
        echo json_encode(['status' => 'erro', 'msg' => 'Erro ao buscar permissões.']);
    }
} elseif ($action === 'carregarPermissao') {
    $id = $_POST['idPermissao'] ?? 0;
    try {
        // Buscar nome e descrição da permissão
        $stmt = $pdo->prepare("SELECT NomePermissao, Descricao FROM tbPermissao WHERE IdPermissao = ?");
        $stmt->execute([$id]);
        $dados = $stmt->fetch(PDO::FETCH_ASSOC);

        // Buscar páginas vinculadas
        $stmtPaginas = $pdo->prepare("SELECT Pagina FROM tbPermissaoPagina WHERE IdPermissao = ?");
        $stmtPaginas->execute([$id]);
        $paginas = $stmtPaginas->fetchAll(PDO::FETCH_COLUMN);

        // Buscar horários permitidos
        $stmtHorarios = $pdo->prepare("SELECT DiaSemana, Hora FROM tbPermissaoHorario WHERE IdPermissao = ?");
        $stmtHorarios->execute([$id]);
        $horarios = $stmtHorarios->fetchAll(PDO::FETCH_ASSOC);

        $horariosSelecionados = array_map(function ($item) {
            return $item['DiaSemana'] . '_' . $item['Hora'];
        }, $horarios);

        echo json_encode([
            'status' => 'ok',
            'nome' => $dados['NomePermissao'] ?? '',
            'descricao' => $dados['Descricao'] ?? '',
            'paginas' => $paginas,
            'horarios' => $horariosSelecionados
        ]);
    } catch (Exception $e) {
        echo json_encode(['status' => 'erro', 'msg' => 'Erro ao carregar permissão.']);
    }
} elseif ($action === 'salvarPermissao') {
    $id = $_POST['idPermissao'] ?? '';
    $nome = $_POST['nomePermissao'] ?? '';
    $descricao = $_POST['descricao'] ?? '';
    $paginas = $_POST['paginas'] ?? [];

    if (trim($nome) === '') {
        echo json_encode(['status' => 'erro', 'msg' => 'Nome da permissão não pode ser vazio.']);
        exit;
    }


    try {
        if (empty($nome) || empty($descricao)) {
            echo json_encode(['status' => 'erro', 'msg' => 'Nome e descrição são obrigatórios.']);
            exit;
        }

        if ($id) {
            $stmt = $pdo->prepare("UPDATE tbPermissao SET NomePermissao = ?, Descricao = ? WHERE IdPermissao = ?");
            $stmt->execute([$nome, $descricao, $id]);
            $pdo->prepare("DELETE FROM tbPermissaoPagina WHERE IdPermissao = ?")->execute([$id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO tbPermissao (NomePermissao, Descricao) VALUES (?, ?)");
            $stmt->execute([$nome, $descricao]);
            $id = $pdo->lastInsertId();
        }

        // SALVA AS PÁGINAS DA PERMISSÃO
        $stmtPagina = $pdo->prepare("INSERT INTO tbPermissaoPagina (IdPermissao, Pagina) VALUES (?, ?)");
        foreach ($paginas as $pagina) {
            $stmtPagina->execute([$id, $pagina]);
        }

        // SALVA OS HORÁRIOS PERMITIDOS
        // O checkbox "Todos os horários e dias" só vem no POST se estiver marcado.
        // Portanto, se ele não vier, consideramos que está desmarcado.
        $todosHorariosDias = isset($_POST['todosHorariosDias']) ? 'on' : 'off';


        // Limpa os horários anteriores
        $pdo->prepare("DELETE FROM tbPermissaoHorario WHERE IdPermissao = ?")->execute([$id]);

        $diasSemana = ['Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sab', 'Dom'];

        // Se "Todos os horários e dias" estiver marcado, salva todas as combinações
        if ($todosHorariosDias === 'on') {
            $stmtHorario = $pdo->prepare("INSERT INTO tbPermissaoHorario (IdPermissao, DiaSemana, Hora) VALUES (?, ?, ?)");
            foreach ($diasSemana as $dia) {
                for ($hora = 0; $hora <= 23; $hora++) {
                    $stmtHorario->execute([$id, $dia, $hora]);
                }
            }
        } elseif (!empty($_POST['horariosSelecionados'])) {
            // Caso contrário, salva apenas os horários marcados
            $stmtHorario = $pdo->prepare("INSERT INTO tbPermissaoHorario (IdPermissao, DiaSemana, Hora) VALUES (?, ?, ?)");
            foreach ($_POST['horariosSelecionados'] as $valor) {
                if (strpos($valor, '_') !== false) {
                    list($dia, $hora) = explode('_', $valor);
                    $stmtHorario->execute([$id, $dia, (int)$hora]);
                }
            }
        }

        echo json_encode(['status' => 'ok', 'msg' => 'Permissão salva com sucesso!']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'erro', 'msg' => 'Erro ao salvar permissão.']);
    }
} elseif ($action === 'excluirPermissao') {
    $id = intval($_POST['idPermissao'] ?? 0);

    try {
        if ($id <= 0) {
            echo json_encode(['status' => 'erro', 'msg' => 'ID de permissão inválido.']);
            exit;
        }

        // Verifica se existem usuários vinculados
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM tbPermissaoUsuario WHERE IdPermissao = ?");
        $stmt->execute([$id]);
        if ($stmt->fetchColumn() > 0) {
            echo json_encode(['status' => 'erro', 'msg' => 'Não é possível excluir. Existem usuários vinculados.']);
            exit;
        }

        // Usa transação para garantir consistência
        $pdo->beginTransaction();

        // Remove horários vinculados (novo)
        $stmt = $pdo->prepare("DELETE FROM tbPermissaoHorario WHERE IdPermissao = ?");
        $stmt->execute([$id]);

        // Remove páginas vinculadas
        $stmt = $pdo->prepare("DELETE FROM tbPermissaoPagina WHERE IdPermissao = ?");
        $stmt->execute([$id]);

        // Remove a própria permissão
        $stmt = $pdo->prepare("DELETE FROM tbPermissao WHERE IdPermissao = ?");
        $stmt->execute([$id]);

        $pdo->commit();

        echo json_encode(['status' => 'ok', 'msg' => 'Permissão excluída com sucesso!']);
    } catch (Exception $e) {
        // Em caso de erro, desfaz alterações parciais
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        // Opcional: log do erro $e->getMessage() para debug
        echo json_encode(['status' => 'erro', 'msg' => 'Erro ao excluir permissão.']);
    }
} else {
    echo json_encode(['status' => 'erro', 'msg' => 'Ação inválida.']);
}
