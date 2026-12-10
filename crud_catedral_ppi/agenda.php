<?php
// ==========================================================
// PÁGINA PÚBLICA: AGENDA DA CATEDRAL
// Próximos eventos agrupados por mês, com filtro por tipo.
// ==========================================================
require 'includes/funcoes.php';
require 'includes/auth.php';
require 'conexao.php';

$tipos = tiposEvento();
$filtro = isset($_GET['tipo'], $tipos[$_GET['tipo']]) ? $_GET['tipo'] : '';

$sql = "SELECT ev.*, en.rua, en.numero, en.cidade, en.UF
        FROM evento ev
        LEFT JOIN endereco en ON ev.id_Endereco = en.id_Endereco
        WHERE ev.data_evento >= CURDATE()" . ($filtro ? " AND ev.tipo_Evento = :tipo" : "") . "
        ORDER BY ev.data_evento, ev.hora_evento";
$stm = $conn->prepare($sql);
$stm->execute($filtro ? [':tipo' => $filtro] : []);

// Agrupa por mês: "Dezembro de 2026" => [eventos]
$porMes = [];
foreach ($stm->fetchAll() as $ev) {
    $chave = mesesAno()[(int) substr($ev->data_evento, 5, 2) - 1] . ' de ' . substr($ev->data_evento, 0, 4);
    $porMes[$chave][] = $ev;
}

$titulo = 'Agenda';
require 'includes/layout_topo.php';
cabecalhoPagina('Agenda da Catedral', 'Solenidades, encontros e celebrações especiais.', 'bi-calendar-event');
?>

<nav class="d-flex flex-wrap gap-2 mb-4" aria-label="Filtrar por tipo de evento">
    <a href="agenda.php" class="selo filtro <?= $filtro ? '' : 'ativo' ?>" <?= $filtro ? '' : 'aria-current="page"' ?>>
        <i class="bi bi-grid" aria-hidden="true"></i> Todos
    </a>
    <?php foreach ($tipos as $tipo => $icone): ?>
        <a href="?tipo=<?= urlencode($tipo) ?>" class="selo filtro <?= $filtro === $tipo ? 'ativo' : '' ?>" <?= $filtro === $tipo ? 'aria-current="page"' : '' ?>>
            <i class="bi <?= $icone ?>" aria-hidden="true"></i> <?= e($tipo) ?>
        </a>
    <?php endforeach; ?>
</nav>

<?php if ($porMes): ?>
    <?php foreach ($porMes as $mes => $eventos): ?>
        <section class="mb-4" aria-label="<?= e($mes) ?>">
            <h2 class="titulo-mes"><?= e($mes) ?></h2>
            <div class="row g-3">
                <?php foreach ($eventos as $ev): $d = dataCurta($ev->data_evento); ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="cartao cartao-evento h-100">
                            <div class="d-flex gap-3">
                                <span class="bloco-data" aria-hidden="true"><span class="mes"><?= $d['mes'] ?></span><span class="dia"><?= $d['dia'] ?></span></span>
                                <div>
                                    <span class="texto-secundario small text-uppercase fw-semibold">
                                        <i class="bi <?= $tipos[$ev->tipo_Evento] ?? 'bi-calendar-event' ?>" aria-hidden="true"></i> <?= e($ev->tipo_Evento) ?>
                                    </span>
                                    <h3 class="h5 mb-1"><?= e($ev->nome_Evento) ?></h3>
                                    <div class="texto-secundario small">
                                        <?= e(ucfirst(dataExtenso($ev->data_evento))) ?>
                                        <?php if ($ev->hora_evento): ?> · <strong><?= horaBR($ev->hora_evento) ?></strong><?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php if ($ev->descricao): ?><p class="mt-2 mb-1 small"><?= e($ev->descricao) ?></p><?php endif; ?>
                            <div class="texto-secundario small mt-auto pt-2"><i class="bi bi-geo-alt" aria-hidden="true"></i> <?= e(enderecoLinha($ev)) ?></div>
                            <?php if ($ev->tipo_Evento === 'Missa'): ?>
                                <a href="pedir_intencao.php?id_Evento=<?= (int) $ev->id_Evento ?>" class="small mt-2"><i class="bi bi-chat-heart" aria-hidden="true"></i> Pedir intenção para esta missa</a>
                            <?php endif; ?>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>
<?php else: ?>
    <div class="cartao vazio">
        <i class="bi bi-calendar-x" aria-hidden="true"></i>
        <h3>Nenhum evento <?= $filtro ? 'deste tipo ' : '' ?>agendado</h3>
        <p>Confira os <a href="horarios.php">horários fixos de missa</a>.</p>
    </div>
<?php endif; ?>

<?php require 'includes/layout_rodape.php'; ?>
