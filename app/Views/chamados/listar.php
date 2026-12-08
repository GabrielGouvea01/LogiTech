<?php
use App\core\View;
?>
<h2>Chamados Técnicos</h2>

<p>
    <strong>Filtrar por status:</strong>
    <a href="?url=chamado/index"><?= empty($statusFiltro) ? '<strong>[Todos]</strong>' : 'Todos' ?></a> |
    <a href="?url=chamado/index&status=Aberto"><?= ($statusFiltro ?? '') === 'Aberto' ? '<strong>[Abertos]</strong>' : 'Abertos' ?></a> |
    <a href="?url=chamado/index&status=Em+Andamento"><?= ($statusFiltro ?? '') === 'Em Andamento' ? '<strong>[Em Andamento]</strong>' : 'Em Andamento' ?></a> |
    <a href="?url=chamado/index&status=Concluida"><?= ($statusFiltro ?? '') === 'Concluida' ? '<strong>[Concluida]</strong>' : 'Concluida' ?></a>
</p>

<?php require __DIR__ . '/../partials/alertas.php'; ?>

<?php if (empty($chamados)): ?>
    <p>Nenhum chamado técnico registrado no momento.</p>
<?php else: ?>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>#ID</th>
                <th>Título</th>
                <th>Prioridade</th>
                <th>Status</th>
                <th>Técnico</th>
                <th>Abertura</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($chamados as $c): ?>
                <tr>
                    <td><?= (int) $c['id'] ?></td>
                    <td><strong><?= View::escapar($c['titulo']) ?></strong></td>
                    <td><?= View::escapar($c['prioridade']) ?></td>
                    <td><?= View::escapar($c['status']) ?></td>
                    <td><?= View::escapar($c['tecnico_nome'] ?? 'Não atribuído') ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($c['criado_em'])) ?></td>
                    <td>
                        <a href="?url=chamado/editar/<?= (int) $c['id'] ?>">Editar</a>
                        <form action="?url=chamado/excluir" method="POST" style="display:inline;" onsubmit="return confirm('Confirma a exclusão deste chamado?');">
                            <?= View::csrfField() ?>
                            <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                            <button type="submit">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>