<?php
require '../includes/admin.php';
require '../classes/Intencao.php';

$id = (int) ($_POST['id_Intencao'] ?? 0);
if ($id <= 0) {
    flash('erro', 'Intenção inválida.');
    redirecionar('listar.php');
}

// ========================================
// VALIDAR (gera o objeto $intencao)
// ========================================
$voltar = 'editar.php?id_Intencao=' . $id;
require '_validar.php';
$intencao->setId($id);

// ========================================
// ATUALIZAR NO BANCO
// ========================================
try {
    $sql = "UPDATE intencao SET
                tipo_Intencao       = :tipo_Intencao,
                nome_Descricao      = :nome_Descricao,
                id_Usuario          = :id_Usuario,
                id_Evento           = :id_Evento,
                nome_Solicitante    = :nome_Solicitante,
                contato_Solicitante = :contato_Solicitante,
                status              = :status
            WHERE id_Intencao = :id";

    $stmt = $conn->prepare($sql);
    ligarCamposIntencao($stmt, $intencao);
    $stmt->bindValue(':id', $intencao->getId(), PDO::PARAM_INT);
    $stmt->execute();

    flash('sucesso', 'Intenção atualizada.');
    redirecionar('listar.php');

} catch (PDOException $e) {
    voltarComErro($voltar, mensagemErroBanco($e, 'intenção'));
}
