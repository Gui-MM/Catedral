<?php
// ==========================================================
// VALIDAÇÃO DO ENDEREÇO (usada por salvar.php e update.php)
// Espera: $voltar. Resultado: $endereco preenchido
// ==========================================================

if (trim($_POST['rua'] ?? '') === '' || trim($_POST['cidade'] ?? '') === '') {
    voltarComErro($voltar, 'Rua e cidade são obrigatórias.');
}
if (!in_array(strtoupper(trim($_POST['UF'] ?? '')), listaUF(), true)) {
    voltarComErro($voltar, 'Selecione uma UF válida.');
}
$cepNumeros = preg_replace('/\D/', '', $_POST['CEP'] ?? '');
if ($cepNumeros !== '' && strlen($cepNumeros) !== 8) {
    voltarComErro($voltar, 'O CEP deve ter 8 números.');
}

$endereco = new Endereco();
$endereco->setRua($_POST['rua']);
$endereco->setNumero($_POST['numero'] ?? '');
$endereco->setBairro($_POST['bairro'] ?? '');
$endereco->setCidade($_POST['cidade']);
$endereco->setUF($_POST['UF']);
$endereco->setCEP($_POST['CEP'] ?? '');

function ligarCamposEndereco(PDOStatement $stmt, Endereco $endereco)
{
    $stmt->bindValue(':rua', $endereco->getRua());
    $stmt->bindValue(':numero', vazioParaNull($endereco->getNumero()));
    $stmt->bindValue(':bairro', vazioParaNull($endereco->getBairro()));
    $stmt->bindValue(':cidade', $endereco->getCidade());
    $stmt->bindValue(':UF', $endereco->getUF());
    $stmt->bindValue(':CEP', vazioParaNull($endereco->getCEP()));
}
