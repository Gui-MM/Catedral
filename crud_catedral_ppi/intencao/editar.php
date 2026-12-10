<?php
require '../includes/admin.php';
require '../classes/Intencao.php';

if (!isset($_GET['id_Intencao']) || !is_numeric($_GET['id_Intencao'])) {
    flash('erro', 'Intenção inválida.');
    redirecionar('listar.php');
}

$stm = $conn->prepare("SELECT * FROM intencao WHERE id_Intencao = :id");
$stm->bindValue(':id', (int) $_GET['id_Intencao'], PDO::PARAM_INT);
$stm->execute();
$row = $stm->fetch();

if (!$row) {
    flash('aviso', 'Intenção não encontrada.');
    redirecionar('listar.php');
}

$intencao = new Intencao();
$intencao->setId($row->id_Intencao);
$intencao->setTipoIntencao($row->tipo_Intencao);
$intencao->setIdUsuario($row->id_Usuario);
$intencao->setNomeDescricao($row->nome_Descricao);
$intencao->setIdEvento($row->id_Evento);
$intencao->setNomeSolicitante($row->nome_Solicitante);
$intencao->setContatoSolicitante($row->contato_Solicitante);
$intencao->setStatus($row->status);

$usuarios = $conn->query("SELECT id_Usuario, nome FROM usuario ORDER BY nome")->fetchAll();

// Missas: as futuras e as dos últimos 30 dias
$missas = $conn->query("SELECT id_Evento, nome_Evento, data_evento, hora_evento FROM evento
                        WHERE tipo_Evento = 'Missa' AND data_evento >= CURDATE() - INTERVAL 30 DAY
                        ORDER BY data_evento, hora_evento")->fetchAll();

$titulo = 'Editar intenção';
require '../includes/layout_topo.php';
cabecalhoPagina('Editar intenção', 'Intenção nº ' . $intencao->getId(), 'bi-pencil-square');
?>

<form method="post" action="update.php" class="cartao validar" novalidate>
    <?= campoCsrf() ?>
    <input type="hidden" name="id_Intencao" value="<?= $intencao->getId() ?>">
    <div class="cartao-corpo">
        <?php require '_campos.php'; ?>
    </div>
    <div class="rodape-form">
        <a href="listar.php" class="btn btn-suave"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar</a>
        <button type="submit" class="btn btn-principal"><i class="bi bi-arrow-repeat" aria-hidden="true"></i> Atualizar</button>
    </div>
</form>

<?php require '../includes/layout_rodape.php'; ?>
