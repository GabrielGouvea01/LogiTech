<?php 
declare(strict_types=1);

$caminho = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$arquivo = __DIR__ . $caminho;

// Se for um arquivo físico existente em public/, serve normalmente
if ($caminho !== '/' && is_file($arquivo)) {
    return false;
}

// Encaminha todas as demais rotas para o front controller
require_once __DIR__ . '/index.php';
?>