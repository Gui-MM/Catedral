<?php
require '../includes/admin.php';

$id = (int) ($_POST['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $id <= 0) {
    flash('erro', 'Requisição de exclusão inválida.');
    redirecionar('listar.php');
}

// a lista de membros é apagada junto (ON DELETE CASCADE)
$stmt = $conn->prepare("DELETE FROM pastoral WHERE id_Pastoral = :id");
$stmt->execute([':id' => $id]);
flash('sucesso', 'Pastoral excluída.');
redirecionar('listar.php');
