<?php
require '../includes/admin.php';
require '../classes/Endereco.php';

$id = (int) ($_POST['id_Endereco'] ?? 0);
if ($id <= 0) {
    flash('erro', 'Endereço inválido.');
    redirecionar('listar.php');
}

// ========================================
// VALIDAR (gera o objeto $endereco)
// ========================================
$voltar = 'editar.php?id_Endereco=' . $id;
require '_validar.php';
$endereco->setId($id);

// ========================================
// ATUALIZAR NO BANCO
// ========================================
try {
    $sql = "UPDATE endereco SET
                rua = :rua, numero = :numero, bairro = :bairro,
                cidade = :cidade, UF = :UF, CEP = :CEP
            WHERE id_Endereco = :id";

    $stmt = $conn->prepare($sql);
    ligarCamposEndereco($stmt, $endereco);
    $stmt->bindValue(':id', $endereco->getId(), PDO::PARAM_INT);
    $stmt->execute();

    flash('sucesso', 'Endereço atualizado.');
    redirecionar('listar.php');

} catch (PDOException $e) {
    voltarComErro($voltar, mensagemErroBanco($e, 'endereço'));
}
