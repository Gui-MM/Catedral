<?php
require '../includes/admin.php';

// Exclusão só por POST (vem da janela de confirmação)
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || (int) ($_POST['id'] ?? 0) <= 0) {
    flash('erro', 'Requisição de exclusão inválida.');
    redirecionar('listar.php');
}

try {
    $stmt = $conn->prepare("DELETE FROM evento WHERE id_Evento = :id");
    $stmt->bindValue(':id', (int) $_POST['id'], PDO::PARAM_INT);
    $stmt->execute();

    flash('sucesso', 'Evento excluído da agenda.');
} catch (PDOException $e) {
    flash('erro', mensagemErroBanco($e, 'evento'));
}

redirecionar('listar.php');
