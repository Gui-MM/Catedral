<?php
// ==========================================================
// VALIDAÇÃO DO REGISTRO SACRAMENTAL (salvar.php e update.php)
// Espera: $voltar. Resultado: $eclesiastico preenchido
// ==========================================================

$tipo = $_POST['tipo_Sacramento'] ?? '';
if (!isset(tiposSacramento()[$tipo])) {
    voltarComErro($voltar, 'Escolha o sacramento.');
}
foreach (['nome_Fiel' => 'o nome do fiel', 'pastor_celebrante' => 'o celebrante', 'livro' => 'o livro', 'folha' => 'a folha', 'termo' => 'o termo'] as $c => $rotulo) {
    if (trim($_POST[$c] ?? '') === '') {
        voltarComErro($voltar, 'Informe ' . $rotulo . '.');
    }
}
if ($tipo === 'M' && trim($_POST['nome_Conjuge'] ?? '') === '') {
    voltarComErro($voltar, 'No matrimônio, informe o nome do cônjuge.');
}
if (!dataValida($_POST['data_Sacramento'] ?? '') || $_POST['data_Sacramento'] > date('Y-m-d')) {
    voltarComErro($voltar, 'Informe uma data de celebração válida (não pode ser futura).');
}
if (!empty($_POST['data_Nascimento']) && !dataValida($_POST['data_Nascimento'])) {
    voltarComErro($voltar, 'A data de nascimento não é válida.');
}

$eclesiastico = new Eclesiastico();
$eclesiastico->setTipoSacramento($tipo);
$eclesiastico->setNomeFiel($_POST['nome_Fiel']);
$eclesiastico->setDataNascimento($_POST['data_Nascimento'] ?? '');
$eclesiastico->setNaturalidade($_POST['naturalidade'] ?? '');
$eclesiastico->setNomePai($_POST['nome_Pai'] ?? '');
$eclesiastico->setNomeMae($_POST['nome_Mae'] ?? '');
$eclesiastico->setNomeConjuge($tipo === 'M' ? ($_POST['nome_Conjuge'] ?? '') : '');
$eclesiastico->setPadrinho($_POST['padrinho'] ?? '');
$eclesiastico->setMadrinha($_POST['madrinha'] ?? '');
$eclesiastico->setPastorCelebrante($_POST['pastor_celebrante']);
$eclesiastico->setDataSacramento($_POST['data_Sacramento']);
$eclesiastico->setLivro($_POST['livro']);
$eclesiastico->setFolha($_POST['folha']);
$eclesiastico->setTermo($_POST['termo']);
$eclesiastico->setObservacoes($_POST['observacoes'] ?? '');
$eclesiastico->setIdUsuario($_POST['id_Usuario'] ?? '');

// Lista de colunas usada no INSERT e no UPDATE
const CAMPOS_SACRAMENTO = [
    'tipo_Sacramento' => 'getTipoSacramento', 'nome_Fiel' => 'getNomeFiel', 'data_Nascimento' => 'getDataNascimento',
    'naturalidade' => 'getNaturalidade', 'nome_Pai' => 'getNomePai', 'nome_Mae' => 'getNomeMae',
    'nome_Conjuge' => 'getNomeConjuge', 'padrinho' => 'getPadrinho', 'madrinha' => 'getMadrinha',
    'pastor_celebrante' => 'getPastorCelebrante', 'data_Sacramento' => 'getDataSacramento',
    'livro' => 'getLivro', 'folha' => 'getFolha', 'termo' => 'getTermo', 'observacoes' => 'getObservacoes',
];

function ligarCamposSacramento(PDOStatement $stmt, Eclesiastico $e)
{
    foreach (CAMPOS_SACRAMENTO as $coluna => $getter) {
        $valor = $e->$getter();
        $stmt->bindValue(':' . $coluna, $valor, $valor === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
    }
    $stmt->bindValue(':id_Usuario', $e->getIdUsuario(), $e->getIdUsuario() ? PDO::PARAM_INT : PDO::PARAM_NULL);
}
