<?php
// ==========================================================
// LISTA DE INTENÇÕES PARA O CELEBRANTE (pronta para imprimir)
// ==========================================================
require '../includes/admin.php';

// Missas para escolher: dos últimos 7 dias em diante
$missas = $conn->query("SELECT id_Evento, nome_Evento, data_evento, hora_evento FROM evento
                        WHERE tipo_Evento = 'Missa' AND data_evento >= CURDATE() - INTERVAL 7 DAY
                        ORDER BY data_evento, hora_evento")->fetchAll();

// Missa escolhida; se nenhuma, a próxima a partir de hoje
$idMissa = (int) ($_GET['id_Evento'] ?? 0);
if (!$idMissa) {
    $idMissa = (int) $conn->query("SELECT id_Evento FROM evento WHERE tipo_Evento = 'Missa' AND data_evento >= CURDATE()
                                   ORDER BY data_evento, hora_evento LIMIT 1")->fetchColumn();
}

$missa = null;
$grupos = [];
$pendentes = 0;
if ($idMissa) {
    $stm = $conn->prepare("SELECT ev.*, en.rua, en.numero, en.cidade, en.UF FROM evento ev
                           LEFT JOIN endereco en ON en.id_Endereco = ev.id_Endereco WHERE ev.id_Evento = :id");
    $stm->execute([':id' => $idMissa]);
    $missa = $stm->fetch();

    // Só intenções APROVADAS entram na lista
    $stm = $conn->prepare("SELECT tipo_Intencao, nome_Descricao FROM intencao
                           WHERE id_Evento = :id AND status = 'A' ORDER BY tipo_Intencao, id_Intencao");
    $stm->execute([':id' => $idMissa]);
    foreach ($stm->fetchAll() as $i) {
        $grupos[$i->tipo_Intencao][] = $i->nome_Descricao;
    }

    $stm = $conn->prepare("SELECT COUNT(*) FROM intencao WHERE id_Evento = :id AND status = 'P'");
    $stm->execute([':id' => $idMissa]);
    $pendentes = (int) $stm->fetchColumn();
}
$total = array_sum(array_map('count', $grupos));

$titulo = 'Lista de intenções para a missa';
require '../includes/layout_topo.php';
?>

<div class="nao-imprimir">
    <?php cabecalhoPagina(
        'Lista para a missa',
        'Intenções aprovadas, organizadas para a leitura do celebrante.',
        'bi-printer',
        $missa ? '<button type="button" class="btn btn-principal" onclick="window.print()"><i class="bi bi-printer" aria-hidden="true"></i> Imprimir / salvar PDF</button>' : ''
    ); ?>

    <form method="get" class="cartao cartao-corpo mb-3 d-flex flex-wrap gap-2 align-items-end">
        <div class="flex-grow-1">
            <label for="id_Evento" class="form-label">Missa</label>
            <select name="id_Evento" id="id_Evento" class="form-select" onchange="this.form.submit()">
                <?php foreach ($missas as $m): ?>
                    <option value="<?= (int) $m->id_Evento ?>" <?= (int) $m->id_Evento === $idMissa ? 'selected' : '' ?>><?= e(rotuloMissa($m)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <noscript><button class="btn btn-suave">Abrir</button></noscript>
        <a href="formulario.php<?= $idMissa ? '?id_Evento=' . $idMissa : '' ?>" class="btn btn-suave"><i class="bi bi-plus-lg" aria-hidden="true"></i> Adicionar intenção</a>
    </form>

    <?php if ($pendentes): ?>
        <div class="aviso-lgpd mb-3">
            <i class="bi bi-hourglass-split" aria-hidden="true"></i>
            <div><strong><?= $pendentes ?> pedido(s) desta missa aguardando aprovação</strong> não aparecem na lista.
                <a href="listar.php?status=P">Analisar agora</a></div>
        </div>
    <?php endif; ?>
</div>

<?php if (!$missa): ?>
    <div class="cartao vazio">
        <i class="bi bi-calendar-x" aria-hidden="true"></i>
        <h3>Nenhuma missa agendada</h3>
        <p>Cadastre um evento do tipo "Missa" para montar a lista.</p>
        <a href="../evento/formulario.php" class="btn btn-principal">Agendar missa</a>
    </div>
<?php else: ?>
    <!-- ================= FOLHA PARA IMPRESSÃO ================= -->
    <article class="folha-impressao">
        <header class="folha-cabecalho">
            <img src="../assets/img/emblema.svg" alt="" width="64" height="64">
            <div>
                <div class="folha-paroquia"><?= e(NOME_PAROQUIA) ?> · <?= e(CIDADE_PAROQUIA) ?></div>
                <h1 class="folha-titulo">Intenções da Santa Missa</h1>
                <div class="folha-missa">
                    <?= e($missa->nome_Evento) ?> — <?= e(ucfirst(dataExtenso($missa->data_evento))) ?><?= $missa->hora_evento ? ', às ' . horaBR($missa->hora_evento) : '' ?>
                </div>
            </div>
        </header>

        <?php if (!$grupos): ?>
            <p class="text-center my-5 texto-secundario">Nenhuma intenção aprovada para esta missa.</p>
        <?php else: ?>
            <p class="folha-abertura"><em>Nesta celebração, rezamos especialmente pelas seguintes intenções:</em></p>

            <?php foreach (tiposIntencao() as $letra => $t): if (empty($grupos[$letra])) continue; ?>
                <section class="folha-grupo">
                    <h2><i class="bi <?= $t['icone'] ?>" aria-hidden="true"></i> <?= e($t['nome']) ?></h2>
                    <ol>
                        <?php foreach ($grupos[$letra] as $texto): ?>
                            <li><?= e($texto) ?></li>
                        <?php endforeach; ?>
                    </ol>
                </section>
            <?php endforeach; ?>

            <p class="folha-encerramento"><em>Por estas e por todas as intenções guardadas em nossos corações, rezemos ao Senhor.</em></p>
        <?php endif; ?>

        <footer class="folha-rodape">
            <span><?= $total ?> intenç<?= $total === 1 ? 'ão' : 'ões' ?></span>
            <span>Emitida em <?= date('d/m/Y \à\s H:i') ?></span>
        </footer>
    </article>
<?php endif; ?>

<?php require '../includes/layout_rodape.php'; ?>
