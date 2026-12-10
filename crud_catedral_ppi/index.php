<?php
// ==========================================================
// SITE PÚBLICO: INÍCIO (não exige login)
// Um apanhado geral das outras abas: horários, agenda,
// pastorais, a história da Catedral e o pedido de intenção.
// ==========================================================
require 'includes/funcoes.php';
require 'includes/auth.php';
require 'conexao.php';

// ---------- Horários fixos, agrupados por dia da semana ----------
$horarios = $conn->query("SELECT * FROM horario_missa ORDER BY dia_Semana, hora")->fetchAll();
$porDia = [];
foreach ($horarios as $h) {
    $porDia[(int) $h->dia_Semana][] = $h;
}
$hojeDia = (int) date('w');

// Próxima missa a partir de agora
$proxima = null;
for ($i = 0; $i < 8 && !$proxima; $i++) {
    $dia = ($hojeDia + $i) % 7;
    foreach ($porDia[$dia] ?? [] as $h) {
        $quando = strtotime(date('Y-m-d', strtotime("+$i day")) . ' ' . $h->hora);
        if ($quando > time()) {
            $proxima = ['quando' => $quando, 'descricao' => $h->descricao];
            break;
        }
    }
}

// ---------- Agenda: próximos eventos ----------
$eventos = $conn->query("SELECT * FROM evento WHERE data_evento >= CURDATE()
                         ORDER BY data_evento, hora_evento LIMIT 4")->fetchAll();
$eventos30 = (int) $conn->query("SELECT COUNT(*) FROM evento
                                 WHERE data_evento BETWEEN CURDATE() AND CURDATE() + INTERVAL 30 DAY")->fetchColumn();

// ---------- Pastorais ativas ----------
$pastorais = $conn->query("SELECT nome, icone, encontros FROM pastoral WHERE ativa = 1 ORDER BY nome")->fetchAll();

// ---------- Números da comunidade (cada um leva a uma aba) ----------
$numeros = [
    ['horarios.php',  'bi-clock',          count($horarios),     'missas por semana'],
    ['agenda.php',    'bi-calendar-event', $eventos30,           'eventos nos próximos 30 dias'],
    ['pastorais.php', 'bi-diagram-3',      count($pastorais),    'pastorais e movimentos'],
    ['historia.php',  'bi-bank',           date('Y') - 1706,     'anos de história missioneira'],
];

$titulo = 'Início';
require 'includes/layout_topo.php';
?>

<!-- ================= BOAS-VINDAS ================= -->
<section class="heroi heroi-publico" aria-labelledby="tituloHeroi">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="sobretitulo">Diocese de Santo Ângelo · Rio Grande do Sul</span>
            <h1 id="tituloHeroi">Seja bem-vindo à <?= e(NOME_PAROQUIA) ?></h1>
            <p>Uma comunidade de fé no coração das Missões. Participe das celebrações, conheça nossas pastorais e confie a Deus as suas intenções.</p>
            <div class="d-flex flex-wrap gap-2 mt-3">
                <a href="pedir_intencao.php" class="btn btn-dourado btn-lg">
                    <i class="bi bi-chat-heart" aria-hidden="true"></i> Pedir uma intenção
                </a>
                <a href="historia.php" class="btn btn-suave btn-lg">
                    <i class="bi bi-bank" aria-hidden="true"></i> Conheça a Catedral
                </a>
            </div>
        </div>
        <?php if ($proxima): ?>
            <div class="col-lg-5">
                <div class="proxima-missa">
                    <span class="sobretitulo">Próxima missa</span>
                    <div class="quando">
                        <?php
                        $diaProx = date('Y-m-d', $proxima['quando']);
                        echo $diaProx === date('Y-m-d') ? 'Hoje' : ($diaProx === date('Y-m-d', strtotime('+1 day')) ? 'Amanhã' : diasSemana()[(int) date('w', $proxima['quando'])]);
                        ?>, <?= horaBR(date('H:i:s', $proxima['quando'])) ?>
                    </div>
                    <?php if ($proxima['descricao']): ?><div><?= e($proxima['descricao']) ?></div><?php endif; ?>
                    <div class="small mt-2 opacity-75"><i class="bi bi-geo-alt" aria-hidden="true"></i> Praça Pinheiro Machado · Centro</div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- ================= NÚMEROS (atalhos para as abas) ================= -->
<h2 class="visually-hidden">A Catedral em números</h2>
<div class="row g-3 mb-4">
    <?php foreach ($numeros as [$url, $icone, $numero, $rotulo]): ?>
        <div class="col-6 col-lg-3">
            <a href="<?= $url ?>" class="cartao estatistica">
                <span class="icone" aria-hidden="true"><i class="bi <?= $icone ?>"></i></span>
                <span><span class="numero d-block"><?= (int) $numero ?></span><span class="rotulo"><?= $rotulo ?></span></span>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <!-- ================= RESUMO: HORÁRIOS ================= -->
    <div class="col-lg-5">
        <section class="cartao h-100 resumo-aba" aria-labelledby="rHorarios">
            <div class="cartao-cabecalho">
                <h2 id="rHorarios"><i class="bi bi-clock" aria-hidden="true"></i> Horários de missa</h2>
                <a href="horarios.php" class="small">Ver todos <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
            <?php if ($porDia): ?>
                <ul class="lista-horarios">
                    <?php foreach ($porDia as $dia => $lista): ?>
                        <li class="<?= $dia === $hojeDia ? 'hoje' : '' ?>">
                            <span class="dia">
                                <?= diasSemana()[$dia] ?>
                                <?php if ($dia === $hojeDia): ?><span class="selo selo-hoje ms-1">Hoje</span><?php endif; ?>
                            </span>
                            <span class="horas"><?= implode(' · ', array_map(fn($h) => horaBR($h->hora), $lista)) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="cartao-corpo texto-secundario mb-0">Horários em atualização.</p>
            <?php endif; ?>
        </section>
    </div>

    <!-- ================= RESUMO: AGENDA ================= -->
    <div class="col-lg-7">
        <section class="cartao h-100 resumo-aba" aria-labelledby="rAgenda">
            <div class="cartao-cabecalho">
                <h2 id="rAgenda"><i class="bi bi-calendar-event" aria-hidden="true"></i> Próximos eventos</h2>
                <a href="agenda.php" class="small">Agenda completa <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
            <?php if ($eventos): ?>
                <ul class="lista-eventos">
                    <?php foreach ($eventos as $ev): $d = dataCurta($ev->data_evento); ?>
                        <li>
                            <span class="bloco-data" aria-hidden="true"><span class="mes"><?= $d['mes'] ?></span><span class="dia"><?= $d['dia'] ?></span></span>
                            <div class="flex-grow-1">
                                <div class="fw-semibold"><?= e($ev->nome_Evento) ?></div>
                                <div class="texto-secundario small">
                                    <i class="bi <?= tiposEvento()[$ev->tipo_Evento] ?? 'bi-calendar-event' ?>" aria-hidden="true"></i>
                                    <?= e($ev->tipo_Evento) ?> · <?= e(ucfirst(dataExtenso($ev->data_evento))) ?><?= $ev->hora_evento ? ' · <strong>' . horaBR($ev->hora_evento) . '</strong>' : '' ?>
                                </div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="cartao-corpo texto-secundario mb-0">Nenhum evento especial agendado no momento.</p>
            <?php endif; ?>
        </section>
    </div>

    <!-- ================= RESUMO: A CATEDRAL ================= -->
    <div class="col-lg-6">
        <section class="cartao cartao-corpo h-100 resumo-aba" aria-labelledby="rHistoria">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <h2 id="rHistoria" class="h4"><i class="bi bi-bank" aria-hidden="true"></i> A Catedral</h2>
                <a href="historia.php" class="small text-nowrap">Ler a história <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
            <p>Erguida no mesmo chão da antiga igreja da Redução de Santo Ângelo Custódio, a Catedral tem a fachada inspirada no templo de São Miguel Arcanjo.</p>
            <ol class="mini-linha">
                <li><strong>1706</strong><span>Fundação da redução</span></li>
                <li><strong>1929</strong><span>Início da obra</span></li>
                <li><strong>1961</strong><span>Torna-se Catedral</span></li>
            </ol>
        </section>
    </div>

    <!-- ================= RESUMO: PASTORAIS ================= -->
    <div class="col-lg-6">
        <section class="cartao cartao-corpo h-100 resumo-aba" aria-labelledby="rPastorais">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <h2 id="rPastorais" class="h4"><i class="bi bi-diagram-3" aria-hidden="true"></i> Pastorais</h2>
                <a href="pastorais.php" class="small text-nowrap">Conhecer todas <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
            <p>Há um lugar para você servir na comunidade:</p>
            <?php if ($pastorais): ?>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($pastorais as $p): ?>
                        <a href="pastorais.php" class="selo filtro" title="<?= e($p->encontros ?? '') ?>">
                            <i class="bi <?= e($p->icone) ?>" aria-hidden="true"></i> <?= e($p->nome) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="texto-secundario mb-0">Pastorais em atualização.</p>
            <?php endif; ?>
        </section>
    </div>
</div>

<!-- ================= PEDIR INTENÇÃO ================= -->
<section class="faixa-intencao mt-4" aria-labelledby="tituloFaixa">
    <div>
        <h2 id="tituloFaixa">Tem uma intenção no coração?</h2>
        <p class="mb-0">Peça para que ela seja lembrada na Santa Missa: ação de graças, saúde, falecidos, aniversários, família…</p>
    </div>
    <a href="pedir_intencao.php" class="btn btn-dourado btn-lg flex-shrink-0">
        <i class="bi bi-send-heart" aria-hidden="true"></i> Pedir intenção
    </a>
</section>

<!-- ================= CONTATO ================= -->
<section class="secao-publica" aria-labelledby="tituloContato">
    <div class="cartao cartao-corpo">
        <div class="row g-4 align-items-center">
            <div class="col-md-7">
                <h2 id="tituloContato" class="h3"><i class="bi bi-geo-alt" aria-hidden="true"></i> Onde estamos</h2>
                <p class="mb-1"><strong><?= e(NOME_PAROQUIA) ?></strong></p>
                <p class="mb-1">Praça Pinheiro Machado · Centro · Santo Ângelo/RS</p>
                <p class="small texto-secundario mb-0">Secretaria paroquial: atendimento para batizados, casamentos, certidões e inscrições na catequese.</p>
            </div>
            <div class="col-md-5">
                <?php if (usuarioLogado()): ?>
                    <a href="<?= ehAdmin() ? 'painel.php' : 'minha_area.php' ?>" class="btn btn-principal w-100">
                        <i class="bi bi-person-circle" aria-hidden="true"></i> <?= ehAdmin() ? 'Ir para o painel' : 'Acessar minha área' ?>
                    </a>
                <?php else: ?>
                    <p class="small texto-secundario mb-2">É fiel da paróquia? Acompanhe suas intenções, sacramentos e dízimo.</p>
                    <a href="login.php" class="btn btn-principal w-100"><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Entrar na minha área</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require 'includes/layout_rodape.php'; ?>
