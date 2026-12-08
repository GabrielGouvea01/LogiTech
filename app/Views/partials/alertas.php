<?php
use App\core\View;
?>
<?php if (!empty($mensagem)): ?>
    <p><strong>Aviso:</strong> <?= View::escapar($mensagem) ?></p>
<?php endif; ?>

<?php if (!empty($erros)): ?>
    <ul>
        <?php foreach ($erros as $erro): ?>
            <li><?= View::escapar($erro) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>