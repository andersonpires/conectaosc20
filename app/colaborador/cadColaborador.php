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
require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php';
require_once 'funcoes.php';

// Atribuindo valores caso existam no $_POST
$Nome = isset($_POST['Nome']) ? $_POST['Nome'] : null;
$Sobrenome = isset($_POST['Sobrenome']) ? $_POST['Sobrenome'] : null;
$CPF = isset($_POST['CPF']) ? $_POST['CPF'] : null;
$Permissao = isset($_POST['Permissao']) ? $_POST['Permissao'] : null;
$WhatsApp = isset($_POST['WhatsApp']) ? $_POST['WhatsApp'] : null;
$Email = isset($_POST['Email']) ? $_POST['Email'] : null;
$Senha = isset($_POST['Senha']) ? $_POST['Senha'] : null;
$hashSenha = password_hash($Senha, PASSWORD_DEFAULT); // Gerar hash com algoritmo padrão

// Definindo os valores das variáveis Foto e Permissao
$nome_arquivo = "padrao.jfif";
if (isset($_FILES['foto'])) {
    $foto = $_FILES['foto'];
    if ($foto !== null) {
        preg_match("/\.(png|jpg|jpeg){1}$/i", $foto["name"], $ext);

        if ($ext == true) {
            $nome_arquivo = md5(uniqid(time())) . "." . $ext[1];
            $caminho_arquivo = $_SESSION['BASE_PATH'] . "/assets/img/fotos/" . $nome_arquivo;
            move_uploaded_file($foto['tmp_name'], $caminho_arquivo);
        }
    } else {
        $nome_arquivo = "padrao.jfif";
    }
}

// Buscar o nome da permissão para preencher o campo Tipo
$Tipo = null;
if ($Permissao) {
    $stmtTipo = $pdo->prepare("SELECT NomePermissao FROM tbPermissao WHERE IdPermissao = ?");
    $stmtTipo->execute([$Permissao]);
    $Tipo = $stmtTipo->fetchColumn();
}

// Se não encontrar o Tipo, cancela o cadastro
if (!$Tipo) {
    $erro = "Erro: permissão inválida. Cadastro cancelado!";
    header("Location: formColaborador.php?erro=" . urlencode($erro));
    exit();
}


$Habilitado = 1;
$Email_confere = 0;

// Preparando a statement
$sql = "INSERT INTO `tbUser` (Foto, Nome, Sobrenome, CPF, IdPermissao, WhatsApp, Email, Senha, Habilitado, Email_confere, Tipo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);

// Vinculando os parâmetros à statement
$stmt->bindParam(1, $nome_arquivo, PDO::PARAM_STR);
$stmt->bindParam(2, $Nome, PDO::PARAM_STR);
$stmt->bindParam(3, $Sobrenome, PDO::PARAM_STR);
$stmt->bindParam(4, $CPF, PDO::PARAM_STR);
$stmt->bindParam(5, $Permissao, PDO::PARAM_STR);
$stmt->bindParam(6, $WhatsApp, PDO::PARAM_STR);
$stmt->bindParam(7, $Email, PDO::PARAM_STR);
$stmt->bindParam(8, $hashSenha, PDO::PARAM_STR);
$stmt->bindParam(9, $Habilitado, PDO::PARAM_INT);
$stmt->bindParam(10, $Email_confere, PDO::PARAM_INT);
$stmt->bindParam(11, $Tipo, PDO::PARAM_STR);

// Executando a statement
$stmt->execute();

$confirma = base64_encode(json_encode([
    'Email' => $Email,
    'token' => $Senha
]));

$url = "https://www.iteva.com.br/conectaosc/login.php?confirma=" . urlencode($confirma);

//Mensagem e-mail
$mensagem = "
    <!DOCTYPE html>
    <html lang='en'>
    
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
            <img src='https://iteva.com.br/conectaosc/assets/img/sistema/logo.png' id=ITEVALogo alt=ITEVA class='align-middle' width='110px'>
        </div>
        <div class='content'>
            <p class='chamada'>Olá, $Nome.</p>
            <p>Você acabou de ser cadastrado no <strong>Sistema Iteva de Gestão de OSCs</strong>.</p>
            <p>Para confirmar seu cadastro clique em <a href='$url'
                    target='_blank'><strong>$url</strong></a> e faça seu login, utilizando seu e-mail e
                senha. A  <strong> sua senha padrão são os 6 primeiros dígitos do seu CPF</strong>. Substitua a sua senha posteriormente.</p>
            <p>Caso não tenha sido você, desconsidere este e-mail.</p>
        </div>
        <div class='footer'>
            ITEVA - Sistema de Gestão de OSCs © - Todos os direitos reservados.
        </div>
    </body>
    
    </html>
                ";

// Verificando se a query foi executada com sucesso
if ($stmt->rowCount() > 0) {
    enviarEmail($Nome, $Email, $mensagem);
    $resultado = "Colaborador%20cadastrado%20com%20sucesso";
    $pdo = null;
    $stmt = null;
    header("Location: formColaborador.php?msg=$resultado");
} else {
    $resultado = "Erro%20ao%20cadastrar%20registro.";
    $pdo = null;
    $stmt = null;
    header("Location: formColaborador.php?erro=$resultado");
}
?>
