<?php
require '../includes/admin.php';

$enderecos     = $conn->query("SELECT * FROM endereco ORDER BY cidade, rua")->fetchAll();
$usuario = null;

$titulo = 'Novo fiel';
require '../includes/layout_topo.php';
cabecalhoPagina('Novo fiel', 'Cadastre uma pessoa da comunidade.', 'bi-person-plus');
?>

<form method="post" action="salvar.php" class="cartao validar" novalidate>
    <?= campoCsrf() ?>
    <div class="cartao-corpo">
        <p class="small text-body-secondary">Campos com <span class="obrigatorio">*</span> são obrigatórios.</p>
        <?php require '_campos.php'; ?>
    </div>
    <div class="rodape-form">
        <a href="listar.php" class="btn btn-suave"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar</a>
        <button type="submit" class="btn btn-principal"><i class="bi bi-check-lg" aria-hidden="true"></i> Salvar cadastro</button>
    </div>
</form>

<?php require '../includes/layout_rodape.php'; ?>
