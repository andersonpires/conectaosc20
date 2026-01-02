<?php
session_set_cookie_params(['httponly' => true]);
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
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php';
require_once 'funcoes.php';

// Atribuindo valores caso existam no $_POST
$IdColaborador = isset($_POST['IdColaborador']) ? $_POST['IdColaborador'] : null;
$fotoString    = isset($_POST['fotostring']) ? $_POST['fotostring'] : null;
$Nome          = isset($_POST['Nome']) ? $_POST['Nome'] : null;
$Sobrenome     = isset($_POST['Sobrenome']) ? $_POST['Sobrenome'] : null;
$IdPermissao = isset($_POST['Permissao']) ? $_POST['Permissao'] : null;
$WhatsApp         = isset($_POST['WhatsApp']) ? $_POST['WhatsApp'] : null;
$Email         = isset($_POST['Email']) ? $_POST['Email'] : null;
$Senha         = isset($_POST['Senha']) ? $_POST['Senha'] : null;

if ($Senha != null) {
    $hashSenha = password_hash($Senha, PASSWORD_DEFAULT); // Gerar hash com algoritmo padrão
}

// Define o nome do arquivo de foto: se não houver upload, mantém o valor antigo
$nome_arquivo = $fotoString;

// Verificando se um arquivo de foto foi enviado
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $foto = $_FILES['foto'];

    // Validando o tipo de arquivo (aceitando png, jpg ou jpeg)
    preg_match("/\.(png|jpg|jpeg){1}$/i", $foto["name"], $ext);
    if ($ext) {
        // Gerando um novo nome único para a foto
        $nome_arquivo = md5(uniqid(time())) . "." . $ext[1];
        // O caminho de upload utiliza BASE_PATH para o caminho absoluto
        $caminho_arquivo = $_SESSION['BASE_PATH'] . "/assets/img/fotos/" . $nome_arquivo;

        // Realiza o upload da nova foto
        if (move_uploaded_file($foto['tmp_name'], $caminho_arquivo)) {
            // Apaga a foto antiga, se existir
            if ($fotoString && file_exists($_SESSION['BASE_PATH'] . "/assets/img/fotos/" . $fotoString)) {
                unlink($_SESSION['BASE_PATH'] . "/assets/img/fotos/" . $fotoString);
            }
        } else {
            echo "<script>alert('Erro ao fazer upload da nova foto.');</script>";
        }
    }
}

// Preparando a query para atualizar os dados
$sql = "UPDATE tbUser SET Foto = ?, Nome = ?, Sobrenome = ?, IdPermissao = ?, WhatsApp = ?, Email = ?";

if ($Senha != null) {
    $sql .= ", Senha = ?";
}

$sql .= " WHERE IdColaborador = ?";

$stmt = $pdo->prepare($sql);

// Vinculando os parâmetros à statement conforme a existência da senha
if ($Senha != null) {
    $stmt->bindParam(1, $nome_arquivo, PDO::PARAM_STR);
    $stmt->bindParam(2, $Nome, PDO::PARAM_STR);
    $stmt->bindParam(3, $Sobrenome, PDO::PARAM_STR);
    $stmt->bindParam(4, $IdPermissao, PDO::PARAM_STR);
    $stmt->bindParam(5, $WhatsApp, PDO::PARAM_STR);
    $stmt->bindParam(6, $Email, PDO::PARAM_STR);
    $stmt->bindParam(7, $hashSenha, PDO::PARAM_STR);
    $stmt->bindParam(8, $IdColaborador, PDO::PARAM_INT);
} else {
    $stmt->bindParam(1, $nome_arquivo, PDO::PARAM_STR);
    $stmt->bindParam(2, $Nome, PDO::PARAM_STR);
    $stmt->bindParam(3, $Sobrenome, PDO::PARAM_STR);
    $stmt->bindParam(4, $IdPermissao, PDO::PARAM_STR);
    $stmt->bindParam(5, $WhatsApp, PDO::PARAM_STR);
    $stmt->bindParam(6, $Email, PDO::PARAM_STR);
    $stmt->bindParam(7, $IdColaborador, PDO::PARAM_INT);
}

// Executando a query
$stmt->execute();

//Mensagem e-mail
$mensagem = "
    <!DOCTYPE html>
    <html lang='pt-br'>
    
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Document</title>
    
        <title>Cadastro no Sistema ITEVA de Gestão de OSCs</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                color: #333;
            }
    
            .header {
                color: #fff;
                background-color: #18385c;
                padding: 10px;
                text-align: center;
            }
    
            .content {
                margin-top: 20px;
                padding: 20px;
                /* background-color: #e6fff5; */
                font-family: 'ember regular';
                font-size: 16px;
            }
    
            .footer {
                margin-top: 20px;
                padding: 10px;
                background-color: #18385c;
                color:#fff;
                text-align: center;
                font-weight: bold;
            }
    
            .chamada {
                font-family: 'ember bold';
                font-size: 22px;
                font-weight: bold;
            }
        </style>
    </head>
    
    <body>
        <div class='header'>
            <img src='https://iteva.com.br/matricula/imagens/logo.png' id=ITEVALogo alt=ITEVA class='align-middle' width='110px'>
        </div>
        <div class='content'>
            <p class='chamada'>Olá, $Nome.</p>
            <p>Seu perfil acabou de ser alterado no <strong>Sistema Iteva de Gestão de OSCs</strong>.</p>
            <p>Caso não tenha sido você, verifique ou troque sua senha.</p>
        </div>
        <div class='footer'>
            ITEVA - Sistema de Gestão de OSCs © - Todos os direitos reservados.
        </div>
    </body>
    
    </html>
                ";

$rowCount = $stmt->rowCount(); 
// Verificando se a query foi executada com sucesso
if ($stmt->rowCount() > 0) {
    enviarEmail($Nome, $Email, $mensagem);
    $resultado = "Registro%20alterado%20com%20sucesso";
    header("Location: formColaborador.php?msg=$resultado");
    exit();
} else {
    $resultado = "Não foi possível alterar o registro!";
    header("Location: formColaborador.php?erro=$resultado");
    exit();
}
?>
