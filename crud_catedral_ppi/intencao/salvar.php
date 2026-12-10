<?php
require '../includes/admin.php';
require '../classes/Intencao.php';

// ========================================
// VALIDAR (gera o objeto $intencao)
// ========================================
$voltar = 'formulario.php';
require '_validar.php';

// ========================================
// INSERIR NO BANCO (registrada pela secretaria)
// ========================================
try {
    $sql = "INSERT INTO intencao
            (tipo_Intencao, nome_Descricao, id_Usuario, id_Evento, nome_Solicitante, contato_Solicitante, status, origem)
            VALUES
            (:tipo_Intencao, :nome_Descricao, :id_Usuario, :id_Evento, :nome_Solicitante, :contato_Solicitante, :status, 'S')";

    $stmt = $conn->prepare($sql);
    ligarCamposIntencao($stmt, $intencao);
    $stmt->execute();

    flash('sucesso', 'Intenção registrada com sucesso.');
    redirecionar('listar.php');

} catch (PDOException $e) {
    voltarComErro($voltar, mensagemErroBanco($e, 'intenção'));
}
