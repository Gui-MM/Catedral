<?php
require '../includes/admin.php';
require '../classes/Endereco.php';

// ========================================
// VALIDAR (gera o objeto $endereco)
// ========================================
$voltar = 'formulario.php';
require '_validar.php';

// ========================================
// INSERIR NO BANCO
// ========================================
try {
    $sql = "INSERT INTO endereco (rua, numero, bairro, cidade, UF, CEP)
            VALUES (:rua, :numero, :bairro, :cidade, :UF, :CEP)";

    $stmt = $conn->prepare($sql);
    ligarCamposEndereco($stmt, $endereco);
    $stmt->execute();

    flash('sucesso', 'Endereço cadastrado.');
    redirecionar('listar.php');

} catch (PDOException $e) {
    voltarComErro($voltar, mensagemErroBanco($e, 'endereço'));
}
