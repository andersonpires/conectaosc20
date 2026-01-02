<?php
/**
 * Script acadêmico para demonstrar varredura e remoção de arquivos ".teste".
 * Obs: Apenas simula a exclusão (não deleta de verdade).
 */

function percorrerPasta($diretorio) {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($diretorio, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );

    foreach ($iterator as $arquivo) {
        if ($arquivo->isFile() && $arquivo->getFilename() === '.htaccess') {
            echo "Encontrado: " . $arquivo->getPathname() . PHP_EOL;

            // 🔒 Simulação de exclusão
            echo "Simulando exclusão de: " . $arquivo->getPathname() . PHP_EOL;

            // Caso queira realmente excluir em ambiente controlado:
            unlink($arquivo->getPathname());
        }
    }
}

// Defina a raiz (pode ser __DIR__ ou outro caminho)
$raiz = __DIR__;
percorrerPasta($raiz);
