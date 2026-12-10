<?php
// Insere (sem id) ou atualiza (com id) um horário de missa
require '../includes/admin.php';
require '../classes/HorarioMissa.php';

$id = (int) ($_POST['id_Horario'] ?? 0);
$voltar = $id ? 'editar.php?id=' . $id : 'listar.php';

if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d/', $_POST['hora'] ?? '') || !in_array((int) ($_POST['dia_Semana'] ?? -1), range(0, 6), true)) {
    voltarComErro($voltar, 'Informe o dia e um horário válido.');
}

$horario = new HorarioMissa();
$horario->setDiaSemana($_POST['dia_Semana']);
$horario->setHora(substr($_POST['hora'], 0, 5));
$horario->setDescricao($_POST['descricao'] ?? '');
$horario->setIdEndereco($_POST['id_Endereco'] ?? '');

try {
    $sql = $id
        ? "UPDATE horario_missa SET dia_Semana = :dia, hora = :hora, descricao = :descricao, id_Endereco = :end WHERE id_Horario = :id"
        : "INSERT INTO horario_missa (dia_Semana, hora, descricao, id_Endereco) VALUES (:dia, :hora, :descricao, :end)";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':dia', $horario->getDiaSemana(), PDO::PARAM_INT);
    $stmt->bindValue(':hora', $horario->getHora());
    $stmt->bindValue(':descricao', $horario->getDescricao());
    $stmt->bindValue(':end', $horario->getIdEndereco(), $horario->getIdEndereco() ? PDO::PARAM_INT : PDO::PARAM_NULL);
    if ($id) {
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    }
    $stmt->execute();

    flash('sucesso', 'Horário ' . ($id ? 'atualizado' : 'adicionado') . ': ' . diasSemana()[$horario->getDiaSemana()] . ' às ' . horaBR($horario->getHora()) . '.');
    redirecionar('listar.php');
} catch (PDOException $e) {
    voltarComErro($voltar, mensagemErroBanco($e, 'horário'));
}
