<?php
require '../includes/admin.php';
require '../classes/Evento.php';

// ========================================
// VALIDAR (gera o objeto $evento)
// ========================================
$voltar = 'formulario.php';
require '_validar.php';

// ========================================
// INSERIR NO BANCO
// ========================================
try {
    $sql = "INSERT INTO evento (tipo_Evento, nome_Evento, data_evento, hora_evento, descricao, id_Endereco)
            VALUES (:tipo_Evento, :nome_Evento, :data_evento, :hora_evento, :descricao, :id_Endereco)";

    $stmt = $conn->prepare($sql);
    ligarCamposEvento($stmt, $evento);
    $stmt->execute();

    flash('sucesso', 'Evento "' . $evento->getNomeEvento() . '" adicionado à agenda.');
    redirecionar('listar.php');

} catch (PDOException $e) {
    voltarComErro($voltar, mensagemErroBanco($e, 'evento'));
}
