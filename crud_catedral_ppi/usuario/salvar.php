<?php
require '../includes/admin.php';
require '../classes/Usuario.php';

// ========================================
// VALIDAR DADOS (gera o objeto $usuario)
// ========================================
$voltar = 'formulario.php';
$senhaObrigatoria = true;
require '_validar.php';

// ========================================
// INSERIR NO BANCO
// ========================================
try {
    $conn->beginTransaction();

    $sql = "INSERT INTO usuario
            (nome, CPF, data_Nascimento, email, telefone, id_Endereco, estado_Civil, sexo, tipo_Usuario, senha,
             dizimista, consentimento_LGPD, data_Consentimento)
            VALUES
            (:nome, :CPF, :data_Nascimento, :email, :telefone, :id_Endereco, :estado_Civil, :sexo, :tipo_Usuario, :senha,
             :dizimista, :consentimento_LGPD, IF(:consentimento_LGPD2 = 1, NOW(), NULL))";

    $stmt = $conn->prepare($sql);
    ligarCamposUsuario($stmt, $usuario);
    $stmt->bindValue(':senha', $usuario->getSenha());
    $stmt->bindValue(':consentimento_LGPD2', $usuario->getConsentimentoLGPD(), PDO::PARAM_INT);
    $stmt->execute();
    $novoId = (int) $conn->lastInsertId();

    // LGPD: registra o consentimento informado no cadastro
    if ($usuario->getConsentimentoLGPD()) {
        registrarConsentimento($conn, $novoId, $usuario->getNome(), $usuario->getEmail(), 'Cadastro de fiel', true);
    }

    $conn->commit();

    flash('sucesso', $usuario->getNome() . ' foi cadastrado(a) com sucesso.');
    redirecionar('listar.php');

} catch (PDOException $e) {
    $conn->rollBack();
    voltarComErro($voltar, mensagemErroBanco($e, 'usuário'));
}
