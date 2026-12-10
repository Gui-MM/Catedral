<?php
require '../includes/admin.php';
require '../classes/Eclesiastico.php';

$id = (int) ($_POST['id_Eclesiastico'] ?? 0);
if ($id <= 0) {
    flash('erro', 'Registro inválido.');
    redirecionar('listar.php');
}

// ========================================
// VALIDAR (gera o objeto $eclesiastico)
// ========================================
$voltar = 'editar.php?id_Eclesiastico=' . $id;
require '_validar.php';
$eclesiastico->setId($id);

// ========================================
// ATUALIZAR NO BANCO
// ========================================
try {
    $sets = [];
    foreach (array_merge(array_keys(CAMPOS_SACRAMENTO), ['id_Usuario']) as $coluna) {
        $sets[] = "$coluna = :$coluna";
    }
    $sql = "UPDATE eclesiastico SET " . implode(', ', $sets) . " WHERE id_Eclesiastico = :id";

    $stmt = $conn->prepare($sql);
    ligarCamposSacramento($stmt, $eclesiastico);
    $stmt->bindValue(':id', $eclesiastico->getId(), PDO::PARAM_INT);
    $stmt->execute();

    flash('sucesso', 'Registro atualizado.');
    redirecionar('listar.php');

} catch (PDOException $e) {
    voltarComErro($voltar, $e->getCode() == 23000 && stripos($e->getMessage(), 'Duplicate') !== false
        ? 'Já existe um registro deste sacramento com o mesmo livro, folha e termo.'
        : mensagemErroBanco($e, 'registro'));
}
