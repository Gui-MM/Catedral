<?php
require '../includes/admin.php';
require '../classes/Usuario.php';

if (!isset($_GET['id_Usuario']) || !is_numeric($_GET['id_Usuario'])) {
    flash('erro', 'Usuário inválido.');
    redirecionar('listar.php');
}

$stm = $conn->prepare("SELECT * FROM usuario WHERE id_Usuario = :id");
$stm->bindValue(':id', (int) $_GET['id_Usuario'], PDO::PARAM_INT);
$stm->execute();
$row = $stm->fetch();

if (!$row) {
    flash('aviso', 'Usuário não encontrado.');
    redirecionar('listar.php');
}

$usuario = new Usuario();
$usuario->setId($row->id_Usuario);
$usuario->setNome($row->nome);
$usuario->setCPF($row->CPF);
$usuario->setDataNascimento($row->data_Nascimento ?? '');
$usuario->setEmail($row->email);
$usuario->setIdEndereco($row->id_Endereco ?? '');
$usuario->setEstadoCivil($row->estado_Civil);
$usuario->setTelefone($row->telefone);
$usuario->setDizimista($row->dizimista);
$usuario->setConsentimentoLGPD($row->consentimento_LGPD);
$usuario->setSexo($row->sexo);
$usuario->setTipoUsuario($row->tipo_Usuario);
// a senha NÃO é carregada: ela fica criptografada e nunca volta para a tela

$enderecos     = $conn->query("SELECT * FROM endereco ORDER BY cidade, rua")->fetchAll();

$titulo = 'Editar fiel';
require '../includes/layout_topo.php';
cabecalhoPagina('Editar cadastro', $usuario->getNome(), 'bi-person-gear');
?>

<form method="post" action="update.php" class="cartao validar" novalidate>
    <?= campoCsrf() ?>
    <input type="hidden" name="id_Usuario" value="<?= $usuario->getId() ?>">
    <div class="cartao-corpo">
        <?php require '_campos.php'; ?>
    </div>
    <div class="rodape-form">
        <a href="listar.php" class="btn btn-suave"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar</a>
        <button type="submit" class="btn btn-principal"><i class="bi bi-arrow-repeat" aria-hidden="true"></i> Atualizar</button>
    </div>
</form>

<?php require '../includes/layout_rodape.php'; ?>
