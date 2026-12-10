<?php
require '../includes/admin.php';

$endereco = null;

$titulo = 'Novo endereço';
require '../includes/layout_topo.php';
cabecalhoPagina('Novo endereço', 'Local de evento ou residência de um fiel.', 'bi-geo-alt');
?>

<form method="post" action="salvar.php" class="cartao validar" novalidate>
    <?= campoCsrf() ?>
    <div class="cartao-corpo">
        <p class="small text-body-secondary">Campos com <span class="obrigatorio">*</span> são obrigatórios.</p>
        <?php require '_campos.php'; ?>
    </div>
    <div class="rodape-form">
        <a href="listar.php" class="btn btn-suave"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar</a>
        <button type="submit" class="btn btn-principal"><i class="bi bi-check-lg" aria-hidden="true"></i> Salvar endereço</button>
    </div>
</form>

<?php require '../includes/layout_rodape.php'; ?>
