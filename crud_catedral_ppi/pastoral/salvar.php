<?php
// Insere (sem id) ou atualiza (com id) uma pastoral
require '../includes/admin.php';
require '../classes/Pastoral.php';

$id = (int) ($_POST['id_Pastoral'] ?? 0);
$voltar = $id ? 'editar.php?id=' . $id : 'formulario.php';

if (trim($_POST['nome'] ?? '') === '') {
    voltarComErro($voltar, 'Informe o nome da pastoral.');
}

$pastoral = new Pastoral();
$pastoral->setNome($_POST['nome']);
$pastoral->setDescricao($_POST['descricao'] ?? '');
$pastoral->setEncontros($_POST['encontros'] ?? '');
$pastoral->setIcone($_POST['icone'] ?? '');
$pastoral->setIdCoordenador($_POST['id_Coordenador'] ?? '');
$pastoral->setAtiva(!empty($_POST['ativa']));

try {
    $sql = $id
        ? "UPDATE pastoral SET nome = :nome, descricao = :descricao, encontros = :encontros, icone = :icone,
                  id_Coordenador = :coord, ativa = :ativa WHERE id_Pastoral = :id"
        : "INSERT INTO pastoral (nome, descricao, encontros, icone, id_Coordenador, ativa)
           VALUES (:nome, :descricao, :encontros, :icone, :coord, :ativa)";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':nome', $pastoral->getNome());
    $stmt->bindValue(':descricao', $pastoral->getDescricao());
    $stmt->bindValue(':encontros', $pastoral->getEncontros());
    $stmt->bindValue(':icone', $pastoral->getIcone());
    $stmt->bindValue(':coord', $pastoral->getIdCoordenador(), $pastoral->getIdCoordenador() ? PDO::PARAM_INT : PDO::PARAM_NULL);
    $stmt->bindValue(':ativa', $pastoral->getAtiva(), PDO::PARAM_INT);
    if ($id) {
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    }
    $stmt->execute();

    flash('sucesso', 'Pastoral "' . $pastoral->getNome() . '" ' . ($id ? 'atualizada.' : 'cadastrada.'));
    redirecionar('listar.php');
} catch (PDOException $e) {
    voltarComErro($voltar, mensagemErroBanco($e, 'pastoral'));
}
