<?php
require '../includes/admin.php';

// Exclusão só por POST (vem da janela de confirmação)
$id = (int) ($_POST['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $id <= 0) {
    flash('erro', 'Requisição de exclusão inválida.');
    redirecionar('listar.php');
}

if ($id === usuarioLogado()['id']) {
    flash('erro', 'Você não pode excluir o seu próprio cadastro enquanto está logado.');
    redirecionar('listar.php');
}

try {
    $stmt = $conn->prepare("DELETE FROM usuario WHERE id_Usuario = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    flash('sucesso', 'Cadastro excluído.');
} catch (PDOException $e) {
    // a exclusão falha se o usuário ainda tiver intenções ou dízimos registrados
    flash('erro', $e->getCode() == 23000
        ? 'Esta pessoa possui intenções ou contribuições de dízimo registradas. Para preservar o histórico, revogue o consentimento ou remova esses registros antes.'
        : mensagemErroBanco($e, 'usuário'));
}

redirecionar('listar.php');
