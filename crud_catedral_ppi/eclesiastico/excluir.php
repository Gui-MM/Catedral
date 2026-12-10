<?php
require '../includes/admin.php';

// Exclusão só por POST (vem da janela de confirmação)
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || (int) ($_POST['id'] ?? 0) <= 0) {
    flash('erro', 'Requisição de exclusão inválida.');
    redirecionar('listar.php');
}

try {
    $stmt = $conn->prepare("DELETE FROM eclesiastico WHERE id_Eclesiastico = :id");
    $stmt->bindValue(':id', (int) $_POST['id'], PDO::PARAM_INT);
    $stmt->execute();

    flash('sucesso', 'Registro sacramental excluído.');
} catch (PDOException $e) {
    flash('erro', $e->getCode() == 23000
        ? 'Este registro está vinculado ao cadastro de um fiel. Remova o vínculo no cadastro antes de excluir.'
        : mensagemErroBanco($e, 'registro'));
}

redirecionar('listar.php');
