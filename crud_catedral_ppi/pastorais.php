<?php
// ==========================================================
// PÁGINA PÚBLICA: PASTORAIS E MOVIMENTOS
// ==========================================================
require 'includes/funcoes.php';
require 'includes/auth.php';
require 'conexao.php';

$pastorais = $conn->query("SELECT p.*, (SELECT COUNT(*) FROM pastoral_membro m WHERE m.id_Pastoral = p.id_Pastoral) AS qtd_membros
                           FROM pastoral p WHERE p.ativa = 1 ORDER BY p.nome")->fetchAll();

$titulo = 'Pastorais';
require 'includes/layout_topo.php';
cabecalhoPagina('Pastorais e Movimentos', 'Há um lugar para você servir na comunidade.', 'bi-diagram-3');
?>

<?php if ($pastorais): ?>
    <div class="row g-3">
        <?php foreach ($pastorais as $p): ?>
            <div class="col-sm-6 col-lg-4 col-xl-3">
                <article class="cartao cartao-pastoral h-100">
                    <span class="icone-pastoral" aria-hidden="true"><i class="bi <?= e($p->icone) ?>"></i></span>
                    <h2 class="h5"><?= e($p->nome) ?></h2>
                    <?php if ($p->descricao): ?><p class="small mb-2"><?= e($p->descricao) ?></p><?php endif; ?>
                    <ul class="list-unstyled small texto-secundario mb-0 mt-auto">
                        <?php if ($p->encontros): ?><li><i class="bi bi-calendar-week" aria-hidden="true"></i> <?= e($p->encontros) ?></li><?php endif; ?>
                        <li><i class="bi bi-people" aria-hidden="true"></i> <?= (int) $p->qtd_membros ?> participante(s)</li>
                    </ul>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="cartao vazio"><i class="bi bi-diagram-3" aria-hidden="true"></i><h3>Pastorais em atualização</h3></div>
<?php endif; ?>

<section class="faixa-intencao mt-4" aria-labelledby="tParticipar">
    <div>
        <h2 id="tParticipar">Quer participar?</h2>
        <p class="mb-0">Procure a secretaria paroquial ou converse com a coordenação após as missas. Toda ajuda é bem-vinda!</p>
    </div>
    <a href="horarios.php" class="btn btn-dourado btn-lg flex-shrink-0"><i class="bi bi-clock" aria-hidden="true"></i> Ver horários</a>
</section>

<?php require 'includes/layout_rodape.php'; ?>
