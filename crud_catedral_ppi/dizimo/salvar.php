<?php
require '../includes/admin.php';
require '../classes/Dizimo.php';

// ========================================
// VALIDAR
// ========================================
$voltar = 'formulario.php';
if (empty($_POST['id_Usuario']) || !preg_match('/^\d{4}-\d{2}$/', $_POST['competencia'] ?? '')) {
    voltarComErro($voltar, 'Escolha o dizimista e o mês de referência.');
}
// aceita 50 · 50,00 · 1.234,50 · 1234.50
if (!preg_match('/^(\d{1,3}(\.\d{3})+|\d{1,7})([.,]\d{1,2})?$/', trim($_POST['valor'] ?? ''))) {
    voltarComErro($voltar, 'Informe um valor válido, por exemplo 50,00.');
}
if (!dataValida($_POST['data_Pagamento'] ?? '') || $_POST['data_Pagamento'] > date('Y-m-d')) {
    voltarComErro($voltar, 'Informe uma data de pagamento válida.');
}

$dizimo = new Dizimo();
$dizimo->setIdUsuario($_POST['id_Usuario']);
$dizimo->setCompetencia($_POST['competencia']);
$dizimo->setValor($_POST['valor']);
$dizimo->setDataPagamento($_POST['data_Pagamento']);
$dizimo->setFormaPagamento(in_array($_POST['forma_Pagamento'] ?? '', Dizimo::formas(), true) ? $_POST['forma_Pagamento'] : 'Pix');

if ($dizimo->getValor() <= 0) {
    voltarComErro($voltar, 'O valor precisa ser maior que zero.');
}

// ========================================
// INSERIR
// ========================================
try {
    $conn->beginTransaction();

    $stmt = $conn->prepare("INSERT INTO dizimo (id_Usuario, competencia, valor, data_Pagamento, forma_Pagamento)
                            VALUES (:u, :c, :v, :d, :f)");
    $stmt->bindValue(':u', $dizimo->getIdUsuario(), PDO::PARAM_INT);
    $stmt->bindValue(':c', $dizimo->getCompetencia());
    $stmt->bindValue(':v', $dizimo->getValor());
    $stmt->bindValue(':d', $dizimo->getDataPagamento());
    $stmt->bindValue(':f', $dizimo->getFormaPagamento());
    $stmt->execute();

    // quem contribui passa a constar como dizimista
    $conn->prepare("UPDATE usuario SET dizimista = 1 WHERE id_Usuario = :u")->execute([':u' => $dizimo->getIdUsuario()]);

    $conn->commit();
    flash('sucesso', 'Contribuição de ' . moeda($dizimo->getValor()) . ' registrada. Obrigado!');
    redirecionar('listar.php?ano=' . substr($dizimo->getCompetencia(), 0, 4));

} catch (PDOException $e) {
    $conn->rollBack();
    voltarComErro($voltar, $e->getCode() == 23000 && stripos($e->getMessage(), 'Duplicate') !== false
        ? 'Já existe uma contribuição deste fiel para esse mês. Exclua o lançamento anterior para corrigir.'
        : mensagemErroBanco($e, 'lançamento'));
}
