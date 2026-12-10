<?php
require '../includes/admin.php';
require '../classes/Usuario.php';

$id = (int) ($_POST['id_Usuario'] ?? 0);
if ($id <= 0) {
    flash('erro', 'Usuário inválido.');
    redirecionar('listar.php');
}

// ========================================
// VALIDAR DADOS (gera o objeto $usuario)
// ========================================
$voltar = 'editar.php?id_Usuario=' . $id;
$senhaObrigatoria = false;  // em branco = mantém a senha atual
require '_validar.php';
$usuario->setId($id);

// Impede que o administrador tire o próprio acesso de administrador
if ($id === usuarioLogado()['id'] && $usuario->getTipoUsuario() !== 'A') {
    voltarComErro($voltar, 'Você não pode remover seu próprio perfil de administrador.');
}

// ========================================
// ATUALIZAR NO BANCO
// ========================================
try {
    $conn->beginTransaction();

    // consentimento anterior, para saber se mudou
    $antes = (int) $conn->query("SELECT consentimento_LGPD FROM usuario WHERE id_Usuario = $id")->fetchColumn();
    $mudouConsentimento = $antes !== (int) $usuario->getConsentimentoLGPD();

    $trocarSenha = $usuario->getSenha() !== null;

    $sql = "UPDATE usuario SET
                nome = :nome,
                CPF = :CPF,
                data_Nascimento = :data_Nascimento,
                email = :email,
                telefone = :telefone,
                id_Endereco = :id_Endereco,
                estado_Civil = :estado_Civil,
                sexo = :sexo,
                tipo_Usuario = :tipo_Usuario,
                dizimista = :dizimista,
                consentimento_LGPD = :consentimento_LGPD"
            . ($mudouConsentimento ? ", data_Consentimento = NOW()" : "")
            . ($trocarSenha ? ", senha = :senha" : "") .
            " WHERE id_Usuario = :id_Usuario";

    $stmt = $conn->prepare($sql);
    ligarCamposUsuario($stmt, $usuario);
    if ($trocarSenha) {
        $stmt->bindValue(':senha', $usuario->getSenha());
    }
    $stmt->bindValue(':id_Usuario', $usuario->getId(), PDO::PARAM_INT);
    $stmt->execute();

    // LGPD: toda mudança no consentimento fica registrada
    if ($mudouConsentimento) {
        registrarConsentimento($conn, $id, $usuario->getNome(), $usuario->getEmail(), 'Cadastro de fiel', $usuario->getConsentimentoLGPD());
    }

    $conn->commit();

    flash('sucesso', 'Cadastro de ' . $usuario->getNome() . ' atualizado' . ($trocarSenha ? ' (senha alterada).' : '.'));
    redirecionar('listar.php');

} catch (PDOException $e) {
    $conn->rollBack();
    voltarComErro($voltar, mensagemErroBanco($e, 'usuário'));
}
