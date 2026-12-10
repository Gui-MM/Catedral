<?php
require '../includes/admin.php';

// Exclusão só por POST (vem da janela de confirmação)
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || (int) ($_POST['id'] ?? 0) <= 0) {
    flash('erro', 'Requisição de exclusão inválida.');
    redirecionar('listar.php');
}

try {
    $stmt = $conn->prepare("DELETE FROM endereco WHERE id_Endereco = :id");
    $stmt->bindValue(':id', (int) $_POST['id'], PDO::PARAM_INT);
    $stmt->execute();

    flash('sucesso', 'Endereço excluído.');
} catch (PDOException $e) {
    flash('erro', $e->getCode() == 23000
        ? 'Este endereço está sendo usado por um evento ou por um fiel. Altere esses cadastros antes de excluir.'
        : mensagemErroBanco($e, 'endereço'));
}

redirecionar('listar.php');
