<?php
require '../includes/admin.php';
require '../classes/Eclesiastico.php';

if (!isset($_GET['id_Eclesiastico']) || !is_numeric($_GET['id_Eclesiastico'])) {
    flash('erro', 'Registro inválido.');
    redirecionar('listar.php');
}

$stm = $conn->prepare("SELECT * FROM eclesiastico WHERE id_Eclesiastico = :id");
$stm->bindValue(':id', (int) $_GET['id_Eclesiastico'], PDO::PARAM_INT);
$stm->execute();
$row = $stm->fetch();

if (!$row) {
    flash('aviso', 'Registro não encontrado.');
    redirecionar('listar.php');
}

$eclesiastico = new Eclesiastico();
$eclesiastico->setId($row->id_Eclesiastico);
$eclesiastico->setTipoSacramento($row->tipo_Sacramento);
$eclesiastico->setNomeFiel($row->nome_Fiel);
$eclesiastico->setDataNascimento($row->data_Nascimento);
$eclesiastico->setNaturalidade($row->naturalidade);
$eclesiastico->setNomePai($row->nome_Pai);
$eclesiastico->setNomeMae($row->nome_Mae);
$eclesiastico->setNomeConjuge($row->nome_Conjuge);
$eclesiastico->setPadrinho($row->padrinho);
$eclesiastico->setMadrinha($row->madrinha);
$eclesiastico->setPastorCelebrante($row->pastor_celebrante);
$eclesiastico->setDataSacramento($row->data_Sacramento);
$eclesiastico->setLivro($row->livro);
$eclesiastico->setFolha($row->folha);
$eclesiastico->setTermo($row->termo);
$eclesiastico->setObservacoes($row->observacoes);
$eclesiastico->setIdUsuario($row->id_Usuario);

$usuarios = $conn->query("SELECT id_Usuario, nome FROM usuario ORDER BY nome")->fetchAll();

$titulo = 'Editar registro sacramental';
require '../includes/layout_topo.php';
cabecalhoPagina(
    'Editar registro',
    tipoSacramento($eclesiastico->getTipoSacramento())['nome'] . ' de ' . $eclesiastico->getNomeFiel(),
    'bi-pencil-square',
    '<a class="btn btn-suave" target="_blank" href="certidao.php?id=' . $eclesiastico->getId() . '"><i class="bi bi-file-earmark-text" aria-hidden="true"></i> Ver certidão</a>'
);
?>

<form method="post" action="update.php" class="cartao validar" novalidate>
    <?= campoCsrf() ?>
    <input type="hidden" name="id_Eclesiastico" value="<?= $eclesiastico->getId() ?>">
    <div class="cartao-corpo">
        <?php require '_campos.php'; ?>
    </div>
    <div class="rodape-form">
        <a href="listar.php" class="btn btn-suave"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar</a>
        <button type="submit" class="btn btn-principal"><i class="bi bi-arrow-repeat" aria-hidden="true"></i> Atualizar</button>
    </div>
</form>

<?php require '../includes/layout_rodape.php'; ?>
