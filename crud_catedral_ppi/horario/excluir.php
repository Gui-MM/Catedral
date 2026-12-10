<?php
require '../includes/admin.php';

$id = (int) ($_POST['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $id <= 0) {
    flash('erro', 'Requisição de exclusão inválida.');
    redirecionar('listar.php');
}

$stmt = $conn->prepare("DELETE FROM horario_missa WHERE id_Horario = :id");
$stmt->execute([':id' => $id]);
flash('sucesso', 'Horário removido.');
redirecionar('listar.php');
