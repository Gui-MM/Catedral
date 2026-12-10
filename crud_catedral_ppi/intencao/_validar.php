<?php
// ==========================================================
// VALIDAÇÃO DA INTENÇÃO (usada por salvar.php e update.php)
// Espera: $voltar. Resultado: $intencao preenchida
// ==========================================================

if (!isset($_POST['tipo_Intencao'], tiposIntencao()[$_POST['tipo_Intencao']]) || trim($_POST['nome_Descricao'] ?? '') === '') {
    voltarComErro($voltar, 'Escolha o tipo e descreva a intenção.');
}
if (empty($_POST['id_Usuario']) && trim($_POST['nome_Solicitante'] ?? '') === '') {
    voltarComErro($voltar, 'Selecione o fiel que pediu ou informe o nome de quem pediu.');
}

$intencao = new Intencao();
$intencao->setTipoIntencao($_POST['tipo_Intencao']);
$intencao->setNomeDescricao($_POST['nome_Descricao']);
$intencao->setIdUsuario($_POST['id_Usuario'] ?? '');
$intencao->setIdEvento($_POST['id_Evento'] ?? '');
$intencao->setNomeSolicitante($_POST['nome_Solicitante'] ?? '');
$intencao->setContatoSolicitante($_POST['contato_Solicitante'] ?? '');
$intencao->setStatus($_POST['status'] ?? 'A');

function ligarCamposIntencao(PDOStatement $stmt, Intencao $i)
{
    $stmt->bindValue(':tipo_Intencao', $i->getTipoIntencao());
    $stmt->bindValue(':nome_Descricao', $i->getNomeDescricao());
    $stmt->bindValue(':id_Usuario', $i->getIdUsuario(), $i->getIdUsuario() ? PDO::PARAM_INT : PDO::PARAM_NULL);
    $stmt->bindValue(':id_Evento', $i->getIdEvento(), $i->getIdEvento() ? PDO::PARAM_INT : PDO::PARAM_NULL);
    $stmt->bindValue(':nome_Solicitante', $i->getNomeSolicitante());
    $stmt->bindValue(':contato_Solicitante', $i->getContatoSolicitante());
    $stmt->bindValue(':status', $i->getStatus());
}
