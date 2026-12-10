<?php
require 'includes/admin.php';

// ========================================
// NÚMEROS DO PAINEL
// ========================================
$totais = $conn->query("
    SELECT
        (SELECT COUNT(*) FROM intencao WHERE status = 'P')               AS pendentes,
        (SELECT COUNT(*) FROM evento WHERE data_evento >= CURDATE())     AS proximos,
        (SELECT COUNT(*) FROM usuario)                                    AS usuarios,
        (SELECT COUNT(*) FROM eclesiastico)                               AS sacramentos,
        (SELECT COALESCE(SUM(valor),0) FROM dizimo
            WHERE competencia = DATE_FORMAT(CURDATE(), '%Y-%m-01'))       AS dizimo_mes,
        (SELECT COUNT(*) FROM usuario WHERE dizimista = 1)                AS dizimistas,
        (SELECT COUNT(*) FROM usuario WHERE consentimento_LGPD = 0)       AS sem_consentimento
")->fetch();

// Próximos eventos (a partir de hoje) com nº de intenções de cada missa
$proximosEventos = $conn->query("
    SELECT ev.*, en.rua, en.numero, en.cidade, en.UF,
           (SELECT COUNT(*) FROM intencao i WHERE i.id_Evento = ev.id_Evento AND i.status = 'A') AS qtd_intencoes
    FROM evento ev
    LEFT JOIN endereco en ON ev.id_Endereco = en.id_Endereco
    WHERE ev.data_evento >= CURDATE()
    ORDER BY ev.data_evento, ev.hora_evento
    LIMIT 6
")->fetchAll();

// Pedidos de intenção aguardando aprovação
$pedidos = $conn->query("
    SELECT i.*, u.nome AS nome_usuario, ev.nome_Evento, ev.data_evento, ev.hora_evento
    FROM intencao i
    LEFT JOIN usuario u ON i.id_Usuario = u.id_Usuario
    LEFT JOIN evento ev ON i.id_Evento = ev.id_Evento
    WHERE i.status = 'P'
    ORDER BY i.data_Pedido
    LIMIT 6
")->fetchAll();

// Intenções aprovadas por tipo
$porTipo = $conn->query("SELECT tipo_Intencao, COUNT(*) AS qtd FROM intencao WHERE status = 'A' GROUP BY tipo_Intencao")
                ->fetchAll(PDO::FETCH_KEY_PAIR);

$hora = (int) date('G');
$saudacao = $hora < 12 ? 'Bom dia' : ($hora < 18 ? 'Boa tarde' : 'Boa noite');
$primeiroNome = explode(' ', usuarioLogado()['nome'])[0];

$titulo = 'Painel';
require 'includes/layout_topo.php';
?>

<section class="heroi" aria-labelledby="tituloHeroi">
    <span class="sobretitulo">Paz e Bem · Painel da Secretaria</span>
    <h1 id="tituloHeroi"><?= $saudacao ?>, <?= e($primeiroNome) ?>!</h1>
    <p>Intenções de missa, agenda, sacramentos, pastorais e dízimo da <?= e(NOME_PAROQUIA) ?> em um só lugar.</p>
    <div class="d-flex flex-wrap gap-2 align-items-center mt-3">
        <a href="intencao/lista_missa.php" class="btn btn-dourado btn-lg">
            <i class="bi bi-printer" aria-hidden="true"></i> Lista para a próxima missa
        </a>
        <a href="intencao/formulario.php" class="btn btn-suave btn-lg">
            <i class="bi bi-plus-circle" aria-hidden="true"></i> Registrar intenção
        </a>
        <span class="data-hoje ms-md-auto"><i class="bi bi-calendar3" aria-hidden="true"></i> <?= e(dataExtenso(date('Y-m-d'))) ?></span>
    </div>
</section>

<h2 class="visually-hidden">Resumo</h2>
<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['intencao/listar.php?status=P', 'bi-hourglass-split', $totais->pendentes,  'Intenções aguardando'],
        ['evento/listar.php?periodo=proximos', 'bi-calendar-event', $totais->proximos, 'Próximos eventos'],
        ['usuario/listar.php',      'bi-people',          $totais->usuarios,    'Fiéis cadastrados'],
        ['eclesiastico/listar.php', 'bi-journal-bookmark',$totais->sacramentos, 'Registros de sacramentos'],
    ];
    foreach ($cards as $c): ?>
        <div class="col-6 col-lg-3">
            <a href="<?= $c[0] ?>" class="cartao estatistica">
                <span class="icone" aria-hidden="true"><i class="bi <?= $c[1] ?>"></i></span>
                <span>
                    <span class="numero d-block"><?= (int) $c[2] ?></span>
                    <span class="rotulo"><?= $c[3] ?></span>
                </span>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">

    <!-- ================= PEDIDOS PENDENTES ================= -->
    <div class="col-lg-6">
        <section class="cartao h-100" aria-labelledby="tituloPedidos">
            <div class="cartao-cabecalho">
                <h2 id="tituloPedidos"><i class="bi bi-inbox" aria-hidden="true"></i> Pedidos para aprovar</h2>
                <a href="intencao/listar.php?status=P" class="small">Ver todos <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
            <?php if ($pedidos): ?>
                <ul class="lista-simples">
                    <?php foreach ($pedidos as $p): ?>
                        <li class="d-flex gap-3 align-items-start">
                            <div class="flex-grow-1">
                                <?= seloIntencao($p->tipo_Intencao) ?>
                                <div class="mt-1"><?= e($p->nome_Descricao) ?></div>
                                <div class="texto-secundario">
                                    <i class="bi bi-person" aria-hidden="true"></i> <?= e($p->nome_usuario ?: $p->nome_Solicitante) ?>
                                    <?php if ($p->nome_Evento): ?> · <i class="bi bi-calendar3" aria-hidden="true"></i> <?= e(rotuloMissa($p)) ?><?php endif; ?>
                                </div>
                            </div>
                            <form method="post" action="intencao/status.php" class="d-flex gap-1 flex-shrink-0">
                                <?= campoCsrf() ?>
                                <input type="hidden" name="id" value="<?= (int) $p->id_Intencao ?>">
                                <input type="hidden" name="voltar" value="painel">
                                <button name="status" value="A" class="btn btn-acao" aria-label="Aprovar intenção"><i class="bi bi-check-lg" aria-hidden="true"></i> <span class="rotulo">Aprovar</span></button>
                                <button name="status" value="R" class="btn btn-acao excluir" aria-label="Recusar intenção"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <div class="vazio">
                    <i class="bi bi-check2-all" aria-hidden="true"></i>
                    <h3>Tudo em dia</h3>
                    <p>Nenhum pedido de intenção aguardando aprovação.</p>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <!-- ================= AGENDA ================= -->
    <div class="col-lg-6">
        <section class="cartao h-100" aria-labelledby="tituloAgenda">
            <div class="cartao-cabecalho">
                <h2 id="tituloAgenda"><i class="bi bi-calendar-week" aria-hidden="true"></i> Próximos eventos</h2>
                <a href="evento/listar.php" class="small">Ver agenda <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
            <?php if ($proximosEventos): ?>
                <ul class="lista-eventos">
                    <?php foreach ($proximosEventos as $ev): $d = dataCurta($ev->data_evento); ?>
                        <li>
                            <span class="bloco-data" aria-hidden="true">
                                <span class="mes"><?= $d['mes'] ?></span>
                                <span class="dia"><?= $d['dia'] ?></span>
                            </span>
                            <div class="flex-grow-1">
                                <div class="fw-semibold"><?= e($ev->nome_Evento) ?></div>
                                <div class="texto-secundario">
                                    <span class="visually-hidden"><?= dataBR($ev->data_evento) ?> – </span>
                                    <?php if ($ev->hora_evento): ?><i class="bi bi-clock" aria-hidden="true"></i> <?= horaBR($ev->hora_evento) ?> · <?php endif; ?>
                                    <?= e($ev->tipo_Evento) ?>
                                </div>
                            </div>
                            <?php if ($ev->tipo_Evento === 'Missa'): ?>
                                <a href="intencao/lista_missa.php?id_Evento=<?= (int) $ev->id_Evento ?>" class="btn btn-acao" title="Lista de intenções desta missa">
                                    <i class="bi bi-printer" aria-hidden="true"></i> <?= (int) $ev->qtd_intencoes ?><span class="visually-hidden"> intenções – imprimir lista</span>
                                </a>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <div class="vazio">
                    <i class="bi bi-calendar-x" aria-hidden="true"></i>
                    <h3>Nenhum evento agendado</h3>
                    <a href="evento/formulario.php" class="btn btn-principal"><i class="bi bi-plus" aria-hidden="true"></i> Novo evento</a>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <!-- ================= DÍZIMO + LGPD ================= -->
    <div class="col-lg-5">
        <section class="cartao h-100" aria-labelledby="tituloDizimo">
            <div class="cartao-cabecalho">
                <h2 id="tituloDizimo"><i class="bi bi-coin" aria-hidden="true"></i> Dízimo de <?= mb_strtolower(mesesAno()[(int) date('n') - 1]) ?></h2>
                <a href="dizimo/listar.php" class="small">Abrir <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="cartao-corpo">
                <div class="d-flex align-items-baseline gap-2 mb-1">
                    <span class="display-6 fw-bold"><?= moeda($totais->dizimo_mes) ?></span>
                </div>
                <p class="texto-secundario"><?= (int) $totais->dizimistas ?> dizimistas cadastrados</p>
                <a href="dizimo/formulario.php" class="btn btn-principal btn-sm"><i class="bi bi-plus-lg" aria-hidden="true"></i> Registrar contribuição</a>

                <?php if ($totais->sem_consentimento): ?>
                    <div class="aviso-lgpd mt-4">
                        <i class="bi bi-shield-exclamation" aria-hidden="true"></i>
                        <div>
                            <strong><?= (int) $totais->sem_consentimento ?> cadastro(s) sem consentimento LGPD.</strong>
                            <a href="usuario/listar.php?lgpd=pendente">Revisar cadastros</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <!-- ================= INTENÇÕES POR TIPO ================= -->
    <div class="col-lg-7">
        <section class="cartao h-100" aria-labelledby="tituloTipos">
            <div class="cartao-cabecalho">
                <h2 id="tituloTipos"><i class="bi bi-bar-chart" aria-hidden="true"></i> Intenções aprovadas por tipo</h2>
            </div>
            <div class="cartao-corpo">
                <?php
                $maior = $porTipo ? max($porTipo) : 1;
                foreach (tiposIntencao() as $letra => $t):
                    $qtd = (int) ($porTipo[$letra] ?? 0);
                    $pct = $maior ? round($qtd / $maior * 100) : 0; ?>
                    <div class="d-flex align-items-center gap-2 mb-2 <?= $t['classe'] ?>">
                        <span class="small flex-shrink-0 rotulo-barra">
                            <i class="bi <?= $t['icone'] ?>" style="color:var(--cor-selo)" aria-hidden="true"></i> <?= e($t['nome']) ?>
                        </span>
                        <div class="flex-grow-1 trilho-barra" role="img" aria-label="<?= e($t['nome']) ?>: <?= $qtd ?> intenções">
                            <div class="rounded-pill h-100" style="width:<?= $pct ?>%;background:var(--cor-selo)"></div>
                        </div>
                        <span class="fw-semibold text-end" style="width:2rem"><?= $qtd ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</div>

<?php require 'includes/layout_rodape.php'; ?>
