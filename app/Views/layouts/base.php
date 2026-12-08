<?php
use App\core\View;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= View::escapar($tituloPagina ?? 'LogiTech - Sistema de Chamados') ?></title>
</head>
<body>
    <header>
        <h1>LogiTech - Suporte Técnico</h1>
        <nav>
            <a href="?url=chamado/index">Chamados</a> |
            <a href="?url=chamado/criar">Novo Chamado</a> |
            <a href="?url=tecnico/index">Técnicos</a>
        </nav>
        <hr>
    </header>

    <main>
        <?= $conteudo ?>
    </main>
</body>
</html>