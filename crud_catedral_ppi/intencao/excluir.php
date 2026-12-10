<?php
require '../includes/admin.php';

// Exclusão só por POST (vem da janela de confirmação).
// Assim um link aberto por engano não apaga nada.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || (int) ($_POST['id'] ?? 0) <= 0) {
    flash('erro', 'Requisição de exclusão inválida.');
    redirecionar('listar.php');
}

try {
    $stmt = $conn->prepare("DELETE FROM intencao WHERE id_Intencao = :id");
    $stmt->bindValue(':id', (int) $_POST['id'], PDO::PARAM_INT);
    $stmt->execute();

    flash('sucesso', 'Intenção excluída.');
} catch (PDOException $e) {
    flash('erro', mensagemErroBanco($e, 'intenção'));
}

redirecionar('listar.php');
