<?php
require '../includes/admin.php';

$ano = (int) ($_GET['ano'] ?? date('Y'));
if ($ano < 2000 || $ano > 2100) {
    $ano = (int) date('Y');
}

// Resumo do ano
$stm = $conn->prepare("SELECT COALESCE(SUM(valor),0) AS total, COUNT(*) AS lancamentos, COUNT(DISTINCT id_Usuario) AS contribuintes
                       FROM dizimo WHERE YEAR(competencia) = :ano");
$stm->execute([':ano' => $ano]);
$resumo = $stm->fetch();

$stm = $conn->prepare("SELECT MONTH(competencia) AS mes, SUM(valor) FROM dizimo WHERE YEAR(competencia) = :ano GROUP BY mes");
$stm->execute([':ano' => $ano]);
$porMes = $stm->fetchAll(PDO::FETCH_KEY_PAIR);

// Mapa: dizimistas × meses
$dizimistas = $conn->query("SELECT id_Usuario, nome, telefone FROM usuario WHERE dizimista = 1 ORDER BY nome")->fetchAll();
$stm = $conn->prepare("SELECT id_Dizimo, id_Usuario, MONTH(competencia) AS mes, valor, data_Pagamento, forma_Pagamento
                       FROM dizimo WHERE YEAR(competencia) = :ano");
$stm->execute([':ano' => $ano]);
$mapa = [];
foreach ($stm->fetchAll() as $d) {
    $mapa[$d->id_Usuario][$d->mes] = $d;
}

// Últimos lançamentos
$ultimos = $conn->query("SELECT d.*, u.nome FROM dizimo d JOIN usuario u ON u.id_Usuario = d.id_Usuario
                         ORDER BY d.data_Pagamento DESC, d.id_Dizimo DESC LIMIT 10")->fetchAll();

$mesAtual = ($ano === (int) date('Y')) ? (int) date('n') : 12;
$meses = mesesAno();

$titulo = 'Dízimo';
require '../includes/layout_topo.php';
cabecalhoPagina('Dízimo', 'Contribuições dos dizimistas em ' . $ano . '.', 'bi-coin',
    '<a class="btn btn-principal" href="formulario.php"><i class="bi bi-plus-lg" aria-hidden="true"></i> Registrar contribuição</a>');
?>

<nav class="d-flex align-items-center gap-2 mb-3" aria-label="Ano">
    <a class="btn btn-acao" href="?ano=<?= $ano - 1 ?>" aria-label="Ano anterior"><i class="bi bi-chevron-left" aria-hidden="true"></i></a>
    <strong class="fs-5"><?= $ano ?></strong>
    <a class="btn btn-acao" href="?ano=<?= $ano + 1 ?>" aria-label="Próximo ano"><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
</nav>

<div class="row g-3 mb-4">
    <?php foreach ([
        ['bi-cash-stack', moeda($resumo->total), 'Arrecadado no ano'],
        ['bi-calendar-check', moeda($porMes[$mesAtual] ?? 0), 'Em ' . mb_strtolower($meses[$mesAtual - 1])],
        ['bi-people', (int) $resumo->contribuintes . ' / ' . count($dizimistas), 'Contribuíram / dizimistas'],
        ['bi-graph-up', moeda($resumo->lancamentos ? $resumo->total / $resumo->lancamentos : 0), 'Contribuição média'],
    ] as $c): ?>
        <div class="col-6 col-lg-3">
            <div class="cartao estatistica">
                <span class="icone" aria-hidden="true"><i class="bi <?= $c[0] ?>"></i></span>
                <span><span class="numero d-block fs-4"><?= $c[1] ?></span><span class="rotulo"><?= $c[2] ?></span></span>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<section class="cartao mb-4" aria-labelledby="tMapa">
    <div class="cartao-cabecalho">
        <h2 id="tMapa"><i class="bi bi-grid-3x3-gap" aria-hidden="true"></i> Mapa de contribuições</h2>
        <span class="small texto-secundario"><i class="bi bi-check-circle-fill" aria-hidden="true"></i> contribuiu ·
            <i class="bi bi-circle" aria-hidden="true"></i> sem registro</span>
    </div>
    <?php if ($dizimistas): ?>
        <div class="table-responsive">
            <table class="table tabela tabela-dizimo">
                <caption class="visually-hidden">Contribuições por mês em <?= $ano ?></caption>
                <thead>
                    <tr>
                        <th scope="col">Dizimista</th>
                        <?php foreach ($meses as $m): ?><th scope="col" class="text-center"><abbr title="<?= $m ?>"><?= mb_substr($m, 0, 3) ?></abbr></th><?php endforeach; ?>
                        <th scope="col" class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dizimistas as $u): $total = 0; ?>
                        <tr>
                            <th scope="row" class="fw-semibold text-nowrap"><?= e($u->nome) ?></th>
                            <?php for ($m = 1; $m <= 12; $m++): $d = $mapa[$u->id_Usuario][$m] ?? null; if ($d) $total += $d->valor; ?>
                                <td class="text-center">
                                    <?php if ($d): ?>
                                        <span class="celula-paga" title="<?= $meses[$m - 1] ?>: <?= moeda($d->valor) ?> em <?= dataBR($d->data_Pagamento) ?> (<?= e($d->forma_Pagamento) ?>)">
                                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i><span class="visually-hidden"><?= $meses[$m - 1] ?>: <?= moeda($d->valor) ?></span>
                                        </span>
                                    <?php elseif ($m <= $mesAtual): ?>
                                        <a class="celula-vazia" href="formulario.php?id_Usuario=<?= (int) $u->id_Usuario ?>&competencia=<?= $ano . '-' . str_pad($m, 2, '0', STR_PAD_LEFT) ?>"
                                           title="Registrar <?= $meses[$m - 1] ?>"><i class="bi bi-circle" aria-hidden="true"></i><span class="visually-hidden">Registrar <?= $meses[$m - 1] ?></span></a>
                                    <?php else: ?>
                                        <span class="texto-secundario" aria-hidden="true">·</span>
                                    <?php endif; ?>
                                </td>
                            <?php endfor; ?>
                            <td class="text-end text-nowrap fw-semibold"><?= moeda($total) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="vazio"><i class="bi bi-coin" aria-hidden="true"></i><h3>Nenhum dizimista</h3>
            <p>Marque "É dizimista" no <a href="../usuario/listar.php">cadastro do fiel</a>.</p></div>
    <?php endif; ?>
</section>

<section class="cartao" aria-labelledby="tUltimos">
    <div class="cartao-cabecalho"><h2 id="tUltimos"><i class="bi bi-clock-history" aria-hidden="true"></i> Últimos lançamentos</h2></div>
    <?php if ($ultimos): ?>
        <div class="table-responsive">
            <table class="table tabela">
                <thead><tr><th scope="col">Data</th><th scope="col">Dizimista</th><th scope="col" class="ocultar-celular">Referência</th>
                    <th scope="col" class="ocultar-celular">Forma</th><th scope="col" class="text-end">Valor</th><th scope="col" class="col-acoes">Ações</th></tr></thead>
                <tbody>
                    <?php foreach ($ultimos as $d): ?>
                        <tr>
                            <td><?= dataBR($d->data_Pagamento) ?></td>
                            <td><?= e($d->nome) ?></td>
                            <td class="ocultar-celular"><?= $meses[(int) substr($d->competencia, 5, 2) - 1] ?>/<?= substr($d->competencia, 0, 4) ?></td>
                            <td class="ocultar-celular"><?= e($d->forma_Pagamento) ?></td>
                            <td class="text-end fw-semibold"><?= moeda($d->valor) ?></td>
                            <td class="col-acoes">
                                <button type="button" class="btn btn-acao excluir" data-excluir="excluir.php" data-id="<?= (int) $d->id_Dizimo ?>"
                                        data-nome="<?= e($d->nome . ' – ' . moeda($d->valor) . ' em ' . dataBR($d->data_Pagamento)) ?>" aria-label="Excluir lançamento">
                                    <i class="bi bi-trash3" aria-hidden="true"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="vazio"><p>Nenhuma contribuição registrada.</p></div>
    <?php endif; ?>
</section>

<?php require '../includes/layout_rodape.php'; ?>
