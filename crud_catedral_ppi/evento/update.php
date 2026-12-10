<?php
require '../includes/admin.php';
require '../classes/Evento.php';

$id = (int) ($_POST['id_Evento'] ?? 0);
if ($id <= 0) {
    flash('erro', 'Evento inválido.');
    redirecionar('listar.php');
}

// ========================================
// VALIDAR (gera o objeto $evento)
// ========================================
$voltar = 'editar.php?id_Evento=' . $id;
require '_validar.php';
$evento->setId($id);

// ========================================
// ATUALIZAR NO BANCO
// ========================================
try {
    $sql = "UPDATE evento SET
                tipo_Evento = :tipo_Evento,
                nome_Evento = :nome_Evento,
                data_evento = :data_evento,
                hora_evento = :hora_evento,
                descricao   = :descricao,
                id_Endereco = :id_Endereco
            WHERE id_Evento = :id";

    $stmt = $conn->prepare($sql);
    ligarCamposEvento($stmt, $evento);
    $stmt->bindValue(':id', $evento->getId(), PDO::PARAM_INT);
    $stmt->execute();

    flash('sucesso', 'Evento atualizado.');
    redirecionar('listar.php');

} catch (PDOException $e) {
    voltarComErro($voltar, mensagemErroBanco($e, 'evento'));
}
