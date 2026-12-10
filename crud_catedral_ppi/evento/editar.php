<?php
require '../includes/admin.php';
require '../classes/Evento.php';

if (!isset($_GET['id_Evento']) || !is_numeric($_GET['id_Evento'])) {
    flash('erro', 'Evento inválido.');
    redirecionar('listar.php');
}

$stm = $conn->prepare("SELECT * FROM evento WHERE id_Evento = :id");
$stm->bindValue(':id', (int) $_GET['id_Evento'], PDO::PARAM_INT);
$stm->execute();
$row = $stm->fetch();

if (!$row) {
    flash('aviso', 'Evento não encontrado.');
    redirecionar('listar.php');
}

$evento = new Evento();
$evento->setId($row->id_Evento);
$evento->setTipoEvento($row->tipo_Evento);
$evento->setNomeEvento($row->nome_Evento);
$evento->setDataEvento($row->data_evento);
$evento->setHoraEvento($row->hora_evento ?? '');
$evento->setDescricao($row->descricao ?? '');
$evento->setIdEndereco($row->id_Endereco);

$enderecos = $conn->query("SELECT * FROM endereco ORDER BY cidade, rua")->fetchAll();

$titulo = 'Editar evento';
require '../includes/layout_topo.php';
cabecalhoPagina('Editar evento', $evento->getNomeEvento(), 'bi-pencil-square');
?>

<form method="post" action="update.php" class="cartao validar" novalidate>
    <?= campoCsrf() ?>
    <input type="hidden" name="id_Evento" value="<?= $evento->getId() ?>">
    <div class="cartao-corpo">
        <?php require '_campos.php'; ?>
    </div>
    <div class="rodape-form">
        <a href="listar.php" class="btn btn-suave"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar</a>
        <button type="submit" class="btn btn-principal"><i class="bi bi-arrow-repeat" aria-hidden="true"></i> Atualizar</button>
    </div>
</form>

<?php require '../includes/layout_rodape.php'; ?>
