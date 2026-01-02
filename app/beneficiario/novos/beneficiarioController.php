<?php
session_set_cookie_params(['httponly' => true]);
ini_set('session.gc_maxlifetime', 86400);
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
require_once 'beneficiarioModel.php';

/*
-------------------------------------------------------
 Trata requisição de DELETE (via POST)
-------------------------------------------------------
*/
if (isset($_POST['delete'])) {

    $id = intval($_POST['delete']);

    if ($id > 0) {
        if (BeneficiarioModel::delete($id)) {
            header("Location: listagemSBenef.php?msg=" . urlencode("Beneficiário excluído com sucesso!"));
            exit;
        } else {
            header("Location: listagemSBenef.php?erro=" . urlencode("Erro ao excluir beneficiário."));
            exit;
        }
    } else {
        header("Location: listagemSBenef.php?erro=" . urlencode("ID inválido para exclusão."));
        exit;
    }
}


/*
-------------------------------------------------------
 Trata mensagens vindas via GET
-------------------------------------------------------
*/
if (isset($_GET['msg']))     $_POST['msg']  = urldecode($_GET['msg']);
if (isset($_GET['erro']))    $_POST['erro'] = urldecode($_GET['erro']);

/*
-------------------------------------------------------
 Recupera parâmetros CPF e ID
-------------------------------------------------------
*/
$cpf = isset($_GET['cpf']) ? preg_replace('/[^0-9]/', '', $_GET['cpf']) : null;
$id  = isset($_GET['id'])  ? intval($_GET['id']) : null;

/*
-------------------------------------------------------
 CASO NÃO TENHA CPF NEM ID → apenas abre o form vazio
-------------------------------------------------------
*/
if (!$cpf && !$id) {
    require 'formBeneficiario.php';
    exit;
}

/*
-------------------------------------------------------
 Se veio CPF, mas inválido, tenta usar ID
-------------------------------------------------------
*/
if ($cpf && strlen($cpf) !== 11) {

    // Se NÃO tiver ID → erro no CPF
    if (!$id) {
        header("Location: beneficiarioController.php?erro=CPF inválido");
        exit;
    }

    // CPF inválido, mas ID existe → ignora CPF e busca pelo ID
    $cpf = null;
}

/*
-------------------------------------------------------
 Busca aluno no banco (CPF tem prioridade)
-------------------------------------------------------
*/
$dados = BeneficiarioModel::getRead($cpf, $id);

/*
-------------------------------------------------------
 Preenche dados para o form
-------------------------------------------------------
*/
if ($dados) {
    // Modo edição
    foreach ($dados as $key => $value) {
        $_POST[$key] = $value;
    }
} else {
    // Modo cadastro (pré-preenche CPF se informado)
    if ($cpf) {
        $_POST['CPF'] = $cpf;
    }
}

/*
-------------------------------------------------------
 Chama o formulário (HTML está todo no form)
-------------------------------------------------------
*/
require 'formBeneficiario.php';
exit;
