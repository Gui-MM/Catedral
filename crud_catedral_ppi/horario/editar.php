<?php
require '../includes/admin.php';
require '../classes/HorarioMissa.php';

$stm = $conn->prepare("SELECT * FROM horario_missa WHERE id_Horario = :id");
$stm->execute([':id' => (int) ($_GET['id'] ?? 0)]);
$row = $stm->fetch();
if (!$row) {
    flash('aviso', 'Horário não encontrado.');
    redirecionar('listar.php');
}

$horario = new HorarioMissa();
$horario->setId($row->id_Horario);
$horario->setDiaSemana($row->dia_Semana);
$horario->setHora($row->hora);
$horario->setDescricao($row->descricao);
$horario->setIdEndereco($row->id_Endereco);

$enderecos = $conn->query("SELECT * FROM endereco ORDER BY cidade, rua")->fetchAll();

$titulo = 'Editar horário';
require '../includes/layout_topo.php';
cabecalhoPagina('Editar horário de missa', diasSemana()[$horario->getDiaSemana()] . ' às ' . horaBR($horario->getHora()), 'bi-pencil-square');
?>

<form method="post" action="salvar.php" class="cartao validar" novalidate style="max-width:640px">
    <?= campoCsrf() ?>
    <input type="hidden" name="id_Horario" value="<?= $horario->getId() ?>">
    <div class="cartao-corpo"><?php require '_campos.php'; ?></div>
    <div class="rodape-form">
        <a href="listar.php" class="btn btn-suave"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar</a>
        <button type="submit" class="btn btn-principal"><i class="bi bi-arrow-repeat" aria-hidden="true"></i> Atualizar</button>
    </div>
</form>

<?php require '../includes/layout_rodape.php'; ?>
