<?php
use App\core\View;
?>
<h2>Editar chamado #<?= (int) $chamado['id'] ?></h2>

<?php require __DIR__ . '/../partials/alertas.php'; ?>

<form action="?url=chamado/atualizar" method="POST">
    <?= View::csrfField() ?>
    <input type="hidden" name="id" value="<?= (int) $chamado['id'] ?>">

    <label for="titulo">Título:</label><br>
    <input type="text" name="titulo" id="titulo" value="<?= View::escapar($chamado['titulo']) ?>"><br><br>

    <label for="prioridade">Prioridade:</label><br>
    <select name="prioridade" id="prioridade">
        <?php foreach (['Baixa', 'Media', 'Alta'] as $p): ?>
            <option value="<?= View::escapar($p) ?>" <?= $chamado['prioridade'] === $p ? 'selected' : '' ?>>
                <?= View::escapar($p) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label for="status">Status:</label><br>
    <select name="status" id="status">
        <?php foreach (['Aberto', 'Em Andamento', 'Concluida'] as $s): ?>
            <option value="<?= View::escapar($s) ?>" <?= $chamado['status'] === $s ? 'selected' : '' ?>>
                <?= View::escapar($s) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label for="descricao">Descrição:</label><br>
    <textarea name="descricao" id="descricao"><?= View::escapar($chamado['descricao']) ?></textarea><br><br>

    <button type="submit">Salvar alterações</button>
    <a href="?url=chamado/index">Cancelar</a>
</form>