<?php
session_start();

// Destroi a sessão existente
session_destroy();

// Excluir o cookie de sessão
$params = session_get_cookie_params();
setcookie(session_name(), '', time() - 42000,
    $params["path"], $params["domain"],
    $params["secure"], $params["httponly"]
);

// Excluir o cookie de login_v3 com todos os parâmetros possíveis
setcookie('login_v3', '', time() - 3600, "/"); 
setcookie('login_v3', '', time() - 3600, "/", "", false, false); // Sem secure e httponly

// Redireciona para a página de login
header("Location: login.php");
exit();
?>
