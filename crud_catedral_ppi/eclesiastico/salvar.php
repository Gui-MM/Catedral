<?php
require '../includes/admin.php';
require '../classes/Eclesiastico.php';

// ========================================
// VALIDAR (gera o objeto $eclesiastico)
// ========================================
$voltar = 'formulario.php';
require '_validar.php';

// ========================================
// INSERIR NO BANCO
// ========================================
try {
    $colunas = array_keys(CAMPOS_SACRAMENTO);
    $colunas[] = 'id_Usuario';
    $sql = "INSERT INTO eclesiastico (" . implode(', ', $colunas) . ")
            VALUES (:" . implode(', :', $colunas) . ")";

    $stmt = $conn->prepare($sql);
    ligarCamposSacramento($stmt, $eclesiastico);
    $stmt->execute();

    flash('sucesso', tipoSacramento($eclesiastico->getTipoSacramento())['nome'] . ' de ' . $eclesiastico->getNomeFiel() . ' registrado(a).');
    redirecionar('listar.php');

} catch (PDOException $e) {
    voltarComErro($voltar, $e->getCode() == 23000 && stripos($e->getMessage(), 'Duplicate') !== false
        ? 'Já existe um registro deste sacramento com o mesmo livro, folha e termo.'
        : mensagemErroBanco($e, 'registro'));
}
