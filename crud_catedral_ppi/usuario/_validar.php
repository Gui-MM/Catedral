<?php
// ==========================================================
// VALIDAÇÃO DO USUÁRIO (usada por salvar.php e update.php)
// Espera: $voltar (página para onde voltar em caso de erro)
//         $senhaObrigatoria (true no cadastro, false na edição)
// Resultado: $usuario preenchido
// ==========================================================

$obrigatorios = ['nome', 'CPF', 'email', 'estado_Civil', 'sexo', 'tipo_Usuario'];
foreach ($obrigatorios as $campo) {
    if (trim($_POST[$campo] ?? '') === '') {
        voltarComErro($voltar, 'Preencha todos os campos obrigatórios (marcados com *).');
    }
}

if (!cpfValido($_POST['CPF'])) {
    voltarComErro($voltar, 'O CPF informado não é válido. Confira os números.');
}
if (!filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL)) {
    voltarComErro($voltar, 'O e-mail informado não é válido.');
}
if (!in_array($_POST['sexo'], ['M', 'F'], true) || !in_array($_POST['tipo_Usuario'], ['N', 'A'], true)) {
    voltarComErro($voltar, 'Opção inválida em sexo ou perfil.');
}
if (!empty($_POST['data_Nascimento']) && (!dataValida($_POST['data_Nascimento']) || $_POST['data_Nascimento'] > date('Y-m-d'))) {
    voltarComErro($voltar, 'A data de nascimento não é válida.');
}

$senha = trim($_POST['senha'] ?? '');
if ($senhaObrigatoria && $senha === '') {
    voltarComErro($voltar, 'Defina uma senha para o usuário.');
}
if ($senha !== '' && mb_strlen($senha) < 6) {
    voltarComErro($voltar, 'A senha precisa ter pelo menos 6 caracteres.');
}

$usuario = new Usuario();
$usuario->setNome($_POST['nome']);
$usuario->setCPF($_POST['CPF']);
$usuario->setDataNascimento($_POST['data_Nascimento'] ?? '');
$usuario->setEmail(mb_strtolower(trim($_POST['email'])));
$usuario->setIdEndereco($_POST['id_Endereco'] ?? '');
$usuario->setEstadoCivil($_POST['estado_Civil']);
$usuario->setTelefone($_POST['telefone'] ?? '');
$usuario->setDizimista(!empty($_POST['dizimista']));
$usuario->setConsentimentoLGPD(!empty($_POST['consentimento_LGPD']));
$usuario->setSexo($_POST['sexo']);
$usuario->setTipoUsuario($_POST['tipo_Usuario']);

// A senha é guardada criptografada (password_hash).
// Para conferir no login: password_verify($senhaDigitada, $hashDoBanco)
if ($senha !== '') {
    $usuario->setSenha(password_hash($senha, PASSWORD_DEFAULT));
}

// Liga os campos comuns ao comando SQL
function ligarCamposUsuario(PDOStatement $stmt, Usuario $usuario)
{
    $stmt->bindValue(':nome', $usuario->getNome());
    $stmt->bindValue(':CPF', $usuario->getCPF());
    $nasc = vazioParaNull($usuario->getDataNascimento());
    $stmt->bindValue(':data_Nascimento', $nasc, $nasc === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
    $stmt->bindValue(':email', $usuario->getEmail());
    $stmt->bindValue(':id_Endereco', $usuario->getIdEndereco(), $usuario->getIdEndereco() === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
    $stmt->bindValue(':estado_Civil', $usuario->getEstadoCivil());
    $stmt->bindValue(':telefone', $usuario->getTelefone());
    $stmt->bindValue(':dizimista', $usuario->getDizimista(), PDO::PARAM_INT);
    $stmt->bindValue(':consentimento_LGPD', $usuario->getConsentimentoLGPD(), PDO::PARAM_INT);
    $stmt->bindValue(':sexo', $usuario->getSexo());
    $stmt->bindValue(':tipo_Usuario', $usuario->getTipoUsuario());
}
