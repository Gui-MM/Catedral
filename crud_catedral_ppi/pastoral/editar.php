<?php
require '../includes/admin.php';
require '../classes/Pastoral.php';

$stm = $conn->prepare("SELECT * FROM pastoral WHERE id_Pastoral = :id");
$stm->execute([':id' => (int) ($_GET['id'] ?? 0)]);
$row = $stm->fetch();
if (!$row) {
    flash('aviso', 'Pastoral não encontrada.');
    redirecionar('listar.php');
}

$pastoral = new Pastoral();
$pastoral->setId($row->id_Pastoral);
$pastoral->setNome($row->nome);
$pastoral->setDescricao($row->descricao);
$pastoral->setEncontros($row->encontros);
$pastoral->setIcone($row->icone);
$pastoral->setIdCoordenador($row->id_Coordenador);
$pastoral->setAtiva($row->ativa);

$usuarios = $conn->query("SELECT id_Usuario, nome FROM usuario ORDER BY nome")->fetchAll();

$titulo = 'Editar pastoral';
require '../includes/layout_topo.php';
cabecalhoPagina('Editar pastoral', $pastoral->getNome(), 'bi-pencil-square');
?>
<form method="post" action="salvar.php" class="cartao validar" novalidate>
    <?= campoCsrf() ?>
    <input type="hidden" name="id_Pastoral" value="<?= $pastoral->getId() ?>">
    <div class="cartao-corpo"><?php require '_campos.php'; ?></div>
    <div class="rodape-form">
        <a href="listar.php" class="btn btn-suave"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar</a>
        <button type="submit" class="btn btn-principal"><i class="bi bi-arrow-repeat" aria-hidden="true"></i> Atualizar</button>
    </div>
</form>
<?php require '../includes/layout_rodape.php'; ?>
