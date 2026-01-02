<?php
session_start();
require_once $_SESSION['BASE_PATH'] . '/conectabd/conexao.php';

$config = $pdo->query("SELECT * FROM tbConfig LIMIT 1")->fetch(PDO::FETCH_ASSOC);

$corPrimaria = $config['CorPrimaria'] ?? '#222E3C';
$corSecundaria = $config['CorSecundaria'] ?? '#F5F7FB';

header("Content-Type: text/css");
?>

:root {
    --bs-primary: <?php echo htmlspecialchars($corPrimaria); ?> !important;
    --bs-secondary: <?php echo htmlspecialchars($corSecundaria); ?> !important;
}

/* 🔵 Cor primária no menu */
.sidebar,
.sidebar-content,
.js-sidebar,
.js-simplebar {
    background-color: var(--bs-primary) !important;
}

.sidebar-item {
    background-color: var(--bs-primary) !important;
}

.sidebar-link {
    background-color: var(--bs-primary) !important;
}

.sidebar-item.active,
.sidebar-item.active > .sidebar-link {
    background-color: var(--bs-primary) !important;
    <!-- color: #fff !important; -->
}

.sidebar-header {
    <!-- color: #fff !important; -->
}

/* ⚪ Cor secundária no conteúdo */
.content,
.container-fluid {
    background-color: var(--bs-secondary) !important;
}

footer,
footer .col-6,
footer .text-start,
footer .text-end,
footer p,
footer a {
    background-color: white !important;
}