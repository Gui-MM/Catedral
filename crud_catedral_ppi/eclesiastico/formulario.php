<?php
require '../includes/admin.php';

$usuarios = $conn->query("SELECT id_Usuario, nome FROM usuario ORDER BY nome")->fetchAll();
$eclesiastico = null;

$titulo = 'Novo registro sacramental';
require '../includes/layout_topo.php';
cabecalhoPagina('Novo registro sacramental', 'Transcreva os dados conforme o livro de registros.', 'bi-journal-plus');
?>

<form method="post" action="salvar.php" class="cartao validar" novalidate>
    <?= campoCsrf() ?>
    <div class="cartao-corpo">
        <p class="small text-body-secondary">Campos com <span class="obrigatorio">*</span> são obrigatórios.</p>
        <?php require '_campos.php'; ?>
    </div>
    <div class="rodape-form">
        <a href="listar.php" class="btn btn-suave"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar</a>
        <button type="submit" class="btn btn-principal"><i class="bi bi-check-lg" aria-hidden="true"></i> Salvar registro</button>
    </div>
</form>

<?php require '../includes/layout_rodape.php'; ?>
