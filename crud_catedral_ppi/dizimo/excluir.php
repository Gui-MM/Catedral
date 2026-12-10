<?php
require '../includes/admin.php';

$id = (int) ($_POST['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $id <= 0) {
    flash('erro', 'Requisição de exclusão inválida.');
    redirecionar('listar.php');
}

$stmt = $conn->prepare("DELETE FROM dizimo WHERE id_Dizimo = :id");
$stmt->execute([':id' => $id]);
flash('sucesso', 'Lançamento excluído.');
redirecionar('listar.php');
