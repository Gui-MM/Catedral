<?php
// ==========================================================
// VALIDAÇÃO DO EVENTO (usada por salvar.php e update.php)
// Espera: $voltar. Resultado: $evento preenchido
// ==========================================================

if (trim($_POST['nome_Evento'] ?? '') === '' || empty($_POST['id_Endereco'])) {
    voltarComErro($voltar, 'Nome e local do evento são obrigatórios.');
}
if (!array_key_exists($_POST['tipo_Evento'] ?? '', tiposEvento())) {
    voltarComErro($voltar, 'Escolha um tipo de evento válido.');
}
if (!dataValida($_POST['data_evento'] ?? '')) {
    voltarComErro($voltar, 'Informe uma data válida para o evento.');
}
if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', substr($_POST['hora_evento'] ?? '', 0, 5))) {
    voltarComErro($voltar, 'Informe um horário válido (ex.: 19:30).');
}

$evento = new Evento();
$evento->setTipoEvento($_POST['tipo_Evento']);
$evento->setNomeEvento($_POST['nome_Evento']);
$evento->setDataEvento($_POST['data_evento']);
$evento->setHoraEvento(substr($_POST['hora_evento'], 0, 5));
$evento->setDescricao($_POST['descricao'] ?? '');
$evento->setIdEndereco($_POST['id_Endereco']);

function ligarCamposEvento(PDOStatement $stmt, Evento $evento)
{
    $stmt->bindValue(':tipo_Evento', $evento->getTipoEvento());
    $stmt->bindValue(':nome_Evento', $evento->getNomeEvento());
    $stmt->bindValue(':data_evento', $evento->getDataEvento());
    $stmt->bindValue(':hora_evento', $evento->getHoraEvento());
    $stmt->bindValue(':descricao', $evento->getDescricao());
    $stmt->bindValue(':id_Endereco', $evento->getIdEndereco(), PDO::PARAM_INT);
}
