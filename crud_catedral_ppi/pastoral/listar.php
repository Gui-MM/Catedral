<?php
require '../includes/admin.php';

$rows = $conn->query("SELECT p.*, u.nome AS coordenador,
                             (SELECT COUNT(*) FROM pastoral_membro m WHERE m.id_Pastoral = p.id_Pastoral) AS qtd_membros
                      FROM pastoral p
                      LEFT JOIN usuario u ON u.id_Usuario = p.id_Coordenador
                      ORDER BY p.ativa DESC, p.nome")->fetchAll();

$titulo = 'Pastorais';
require '../includes/layout_topo.php';
cabecalhoPagina('Pastorais e Movimentos', 'Grupos de serviço da comunidade e seus membros.', 'bi-diagram-3',
    '<a class="btn btn-principal" href="formulario.php"><i class="bi bi-plus-lg" aria-hidden="true"></i> Nova pastoral</a>');
?>

<?php if ($rows): ?>
    <div class="row g-3">
        <?php foreach ($rows as $p): ?>
            <div class="col-md-6 col-xl-4">
                <article class="cartao cartao-pastoral h-100 <?= $p->ativa ? '' : 'inativa' ?>">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <span class="icone-pastoral" aria-hidden="true"><i class="bi <?= e($p->icone) ?>"></i></span>
                        <?php if (!$p->ativa): ?><span class="selo selo-passado"><i class="bi bi-pause-circle" aria-hidden="true"></i> Inativa</span><?php endif; ?>
                    </div>
                    <h2 class="h4 mb-1"><?= e($p->nome) ?></h2>
                    <?php if ($p->descricao): ?><p class="small mb-2"><?= e($p->descricao) ?></p><?php endif; ?>
                    <ul class="list-unstyled small texto-secundario mb-3">
                        <li><i class="bi bi-person-badge" aria-hidden="true"></i> Coordenação: <?= e($p->coordenador ?: 'não definida') ?></li>
                        <?php if ($p->encontros): ?><li><i class="bi bi-calendar-week" aria-hidden="true"></i> <?= e($p->encontros) ?></li><?php endif; ?>
                        <li><i class="bi bi-people" aria-hidden="true"></i> <?= (int) $p->qtd_membros ?> membro(s)</li>
                    </ul>
                    <div class="d-flex gap-1 mt-auto">
                        <a href="membros.php?id=<?= (int) $p->id_Pastoral ?>" class="btn btn-acao flex-grow-1"><i class="bi bi-people" aria-hidden="true"></i> Membros</a>
                        <a href="editar.php?id=<?= (int) $p->id_Pastoral ?>" class="btn btn-acao" aria-label="Editar <?= e($p->nome) ?>"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                        <button type="button" class="btn btn-acao excluir" data-excluir="excluir.php" data-id="<?= (int) $p->id_Pastoral ?>"
                                data-nome="<?= e($p->nome) ?> (e a lista de membros)" aria-label="Excluir <?= e($p->nome) ?>"><i class="bi bi-trash3" aria-hidden="true"></i></button>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="cartao vazio">
        <i class="bi bi-diagram-3" aria-hidden="true"></i>
        <h3>Nenhuma pastoral cadastrada</h3>
        <a href="formulario.php" class="btn btn-principal">Cadastrar a primeira</a>
    </div>
<?php endif; ?>

<?php require '../includes/layout_rodape.php'; ?>
