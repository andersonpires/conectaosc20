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

// Atribuindo valores caso existam no $_POST
$IdColaborador = isset($_POST['IdColaborador']) ? $_POST['IdColaborador'] : null;
$fotoString = isset($_POST['fotostring']) ? $_POST['fotostring'] : null;
$Nome = isset($_POST['Nome']) ? $_POST['Nome'] : null;
$Sobrenome = isset($_POST['Sobrenome']) ? $_POST['Sobrenome'] : null;
// $CPF = isset($_POST['cpf']) ? $_POST['cpf'] : null;
// $Tipo = isset($_POST['Tipo']) ? $_POST['Tipo'] : null;
$WhatsApp = isset($_POST['WhatsApp']) ? $_POST['WhatsApp'] : null;
$Email = isset($_POST['Email']) ? $_POST['Email'] : null;
$Senha = isset($_POST['Senha']) ? $_POST['Senha'] : null;
if ($Senha != null){
    $hashSenha = password_hash($Senha, PASSWORD_DEFAULT); // Gerar hash com algoritmo padrão
}
$CidadeEstado = isset($_POST['CidadeEstado']) ? $_POST['CidadeEstado'] : null;
$Trabalho = isset($_POST['Trabalho']) ? $_POST['Trabalho'] : null;


// Definindo os valores das variáveis Foto e Tipo
$nome_arquivo = $fotoString;


// Verificando se um arquivo de foto foi enviado
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $foto = $_FILES['foto'];

    // Validando o tipo de arquivo
    preg_match("/\.(png|jpg|jpeg){1}$/i", $foto["name"], $ext);
    if ($ext == true) {
        $nome_arquivo = md5(uniqid(time())) . "." . $ext[1];
        $caminho_arquivo = $_SESSION['BASE_PATH'] . "/assets/img/fotos/" . $nome_arquivo;
        move_uploaded_file($foto['tmp_name'], $caminho_arquivo);
    }
} else {
    $nome_arquivo = $fotoString;
}

// Preparando a query para atualizar os dados
// Construção da query base
$sql = "UPDATE tbUser SET Foto = ?, Nome = ?, Sobrenome = ?, WhatsApp = ?, Email = ?, CidadeEstado = ?, Trabalho = ?";

// Verifica se a senha deve ser atualizada
if ($Senha != null) {
    $sql .= ", Senha = ?";
}

$sql .= " WHERE IdColaborador = ?";

// Preparar a consulta
$stmt = $pdo->prepare($sql);

// Criar um array com os valores para vincular
$params = [$nome_arquivo, $Nome, $Sobrenome, $WhatsApp, $Email, $CidadeEstado, $Trabalho];

if ($Senha != null) {
    $params[] = $hashSenha; // Adiciona a senha se for informada
}

$params[] = $IdColaborador; // Adiciona o IdColaborador ao final

// Executar a query com os parâmetros
$stmt->execute($params);

// Verificar se a query foi executada com sucesso
if ($stmt->rowCount() > 0) {
    $resultado = "Registro%20alterado%20com%20sucesso";
    header("Location: https://www.iteva.com.br/conectaosc/login.php?msg=$resultado");
} else {
    $resultado = "Não foi possível alterar o registro!";
    header("Location: perfil.php?erro=$resultado");
}

?>
