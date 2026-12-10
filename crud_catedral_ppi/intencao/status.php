<?php
// ==========================================================
// APROVAR / RECUSAR UMA INTENÇÃO (pedidos online)
// ==========================================================
require '../includes/admin.php';

$id     = (int) ($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';
$voltar = ($_POST['voltar'] ?? '') === 'painel' ? '../painel.php' : 'listar.php?status=P';

if ($id <= 0 || !isset(statusIntencao()[$status])) {
    flash('erro', 'Ação inválida.');
    redirecionar($voltar);
}

$stmt = $conn->prepare("UPDATE intencao SET status = :s WHERE id_Intencao = :id");
$stmt->execute([':s' => $status, ':id' => $id]);

flash('sucesso', $status === 'A' ? 'Intenção aprovada: ela já aparece na lista da missa.' : 'Intenção marcada como ' . mb_strtolower(statusIntencao()[$status]['nome']) . '.');
redirecionar($voltar);
