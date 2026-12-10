<?php
require '../includes/admin.php';
require '../classes/Endereco.php';

if (!isset($_GET['id_Endereco']) || !is_numeric($_GET['id_Endereco'])) {
    flash('erro', 'Endereço inválido.');
    redirecionar('listar.php');
}

$stm = $conn->prepare("SELECT * FROM endereco WHERE id_Endereco = :id");
$stm->bindValue(':id', (int) $_GET['id_Endereco'], PDO::PARAM_INT);
$stm->execute();
$row = $stm->fetch();

if (!$row) {
    flash('aviso', 'Endereço não encontrado.');
    redirecionar('listar.php');
}

$endereco = new Endereco();
$endereco->setId($row->id_Endereco);
$endereco->setRua($row->rua);
$endereco->setNumero($row->numero ?? '');
$endereco->setBairro($row->bairro ?? '');
$endereco->setCidade($row->cidade);
$endereco->setUF($row->UF);
$endereco->setCEP($row->CEP ?? '');

$titulo = 'Editar endereço';
require '../includes/layout_topo.php';
cabecalhoPagina('Editar endereço', enderecoLinha($row), 'bi-pencil-square');
?>

<form method="post" action="update.php" class="cartao validar" novalidate>
    <?= campoCsrf() ?>
    <input type="hidden" name="id_Endereco" value="<?= $endereco->getId() ?>">
    <div class="cartao-corpo">
        <?php require '_campos.php'; ?>
    </div>
    <div class="rodape-form">
        <a href="listar.php" class="btn btn-suave"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar</a>
        <button type="submit" class="btn btn-principal"><i class="bi bi-arrow-repeat" aria-hidden="true"></i> Atualizar</button>
    </div>
</form>

<?php require '../includes/layout_rodape.php'; ?>
