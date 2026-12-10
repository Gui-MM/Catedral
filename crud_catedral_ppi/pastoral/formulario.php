<?php
require '../includes/admin.php';

$usuarios = $conn->query("SELECT id_Usuario, nome FROM usuario ORDER BY nome")->fetchAll();
$pastoral = null;

$titulo = 'Nova pastoral';
require '../includes/layout_topo.php';
cabecalhoPagina('Nova pastoral', 'Cadastre um grupo de serviço da comunidade.', 'bi-diagram-3');
?>
<form method="post" action="salvar.php" class="cartao validar" novalidate>
    <?= campoCsrf() ?>
    <div class="cartao-corpo"><?php require '_campos.php'; ?></div>
    <div class="rodape-form">
        <a href="listar.php" class="btn btn-suave"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar</a>
        <button type="submit" class="btn btn-principal"><i class="bi bi-check-lg" aria-hidden="true"></i> Salvar pastoral</button>
    </div>
</form>
<?php require '../includes/layout_rodape.php'; ?>
