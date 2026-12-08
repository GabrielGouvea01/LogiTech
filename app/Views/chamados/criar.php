<?php
use App\core\View;
?>
<h2>Novo Chamado</h2>

<?php require __DIR__ . '/../partials/alertas.php'; ?>

<form action="?url=chamado/salvar" method="POST">
    <?= View::csrfField() ?>
    <label for="titulo">Título:</label><br>
    <input type="text" name="titulo" id="titulo" value="<?= View::escapar($dadosAntigos['titulo'] ?? '') ?>"><br><br>

    <label for="prioridade">Prioridade:</label><br>
    <select name="prioridade" id="prioridade">
        <?php foreach (['Baixa', 'Media', 'Alta'] as $p): ?>
            <option value="<?= View::escapar($p) ?>" <?= ($dadosAntigos['prioridade'] ?? 'Media') === $p ? 'selected' : '' ?>>
                <?= View::escapar($p) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label for="descricao">Descrição:</label><br>
    <textarea name="descricao" id="descricao"><?= View::escapar($dadosAntigos['descricao'] ?? '') ?></textarea><br><br>

    <button type="submit">Registrar chamado</button>
    <a href="?url=chamado/index">Cancelar</a>
</form>