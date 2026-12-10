<?php
require '../includes/admin.php';

// Filtros opcionais: ?tipo=A  e  ?status=P
$tipos  = tiposIntencao();
$todosStatus = statusIntencao();
$filtroTipo   = isset($_GET['tipo'], $tipos[$_GET['tipo']]) ? $_GET['tipo'] : '';
$filtroStatus = isset($_GET['status'], $todosStatus[$_GET['status']]) ? $_GET['status'] : '';

$where = [];
$params = [];
if ($filtroTipo) {
    $where[] = 'i.tipo_Intencao = :tipo';
    $params[':tipo'] = $filtroTipo;
}
if ($filtroStatus) {
    $where[] = 'i.status = :status';
    $params[':status'] = $filtroStatus;
}

$sql = "SELECT i.*, u.nome AS nome_usuario, ev.nome_Evento, ev.data_evento, ev.hora_evento
        FROM intencao i
        LEFT JOIN usuario u ON i.id_Usuario = u.id_Usuario
        LEFT JOIN evento ev ON i.id_Evento = ev.id_Evento"
     . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
     . " ORDER BY (i.status = 'P') DESC, i.data_Pedido DESC";

$stm = $conn->prepare($sql);
$stm->execute($params);
$rows = $stm->fetchAll();

$contagem = $conn->query("SELECT status, COUNT(*) FROM intencao GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);

// Dados para o cálculo de estatísticas no Web Worker.
// Só campos de contagem: nenhum nome, contato ou texto da intenção (LGPD).
$dadosEstatistica = array_map(function ($r) {
    return [
        'tipo'   => $r->tipo_Intencao,
        'status' => $r->status,
        'origem' => $r->origem,
        'data'   => $r->data_Pedido,
        'missa'  => $r->id_Evento ? (int) $r->id_Evento : null,
    ];
}, $rows);

// Rótulos usados para mostrar o resultado
$nomesEstatistica = [
    'tipos'  => array_map(fn ($t) => $t['nome'], $tipos),
    'status' => array_map(fn ($s) => $s['nome'], $todosStatus),
    'origem' => ['O' => 'Online', 'S' => 'Secretaria'],
];

// monta links preservando o outro filtro
function linkFiltro($tipo, $status)
{
    $q = array_filter(['tipo' => $tipo, 'status' => $status]);
    return 'listar.php' . ($q ? '?' . http_build_query($q) : '');
}

$titulo = 'Intenções';
require '../includes/layout_topo.php';

cabecalhoPagina(
    'Intenções de Missa',
    'Pedidos de oração dos fiéis que serão lembrados nas celebrações.',
    'bi-chat-heart',
    '<a class="btn btn-suave" href="lista_missa.php"><i class="bi bi-printer" aria-hidden="true"></i> Lista para a missa</a>'
    . '<a class="btn btn-principal" href="formulario.php"><i class="bi bi-plus-lg" aria-hidden="true"></i> Nova intenção</a>'
);
?>

<!-- Filtro por situação -->
<ul class="nav nav-pills mb-2 gap-1" aria-label="Filtrar por situação">
    <li class="nav-item">
        <a class="nav-link <?= $filtroStatus ? '' : 'active' ?>" href="<?= linkFiltro($filtroTipo, '') ?>"
           <?= $filtroStatus ? 'style="color:var(--cat-texto)"' : 'aria-current="page" style="background:var(--cat-primaria)"' ?>>
            <i class="bi bi-list-ul" aria-hidden="true"></i> Todas
        </a>
    </li>
    <?php foreach ($todosStatus as $letra => $s): $ativo = $filtroStatus === $letra; ?>
        <li class="nav-item">
            <a class="nav-link <?= $ativo ? 'active' : '' ?>" href="<?= linkFiltro($filtroTipo, $letra) ?>"
               <?= $ativo ? 'aria-current="page" style="background:var(--cat-primaria)"' : 'style="color:var(--cat-texto)"' ?>>
                <i class="bi <?= $s['icone'] ?>" aria-hidden="true"></i> <?= $s['nome'] ?>
                <span class="badge rounded-pill text-bg-light border ms-1"><?= (int) ($contagem[$letra] ?? 0) ?></span>
            </a>
        </li>
    <?php endforeach; ?>
</ul>

<!-- Filtro por tipo -->
<nav class="d-flex flex-wrap gap-2 mb-3" aria-label="Filtrar por tipo">
    <a href="<?= linkFiltro('', $filtroStatus) ?>" class="selo filtro <?= $filtroTipo ? '' : 'ativo' ?>" <?= $filtroTipo ? '' : 'aria-current="page"' ?>>
        <i class="bi bi-grid" aria-hidden="true"></i> Todos os tipos
    </a>
    <?php foreach ($tipos as $letra => $t): $ativo = $filtroTipo === $letra; ?>
        <a href="<?= linkFiltro($letra, $filtroStatus) ?>" class="selo filtro <?= $t['classe'] ?> <?= $ativo ? 'ativo' : '' ?>" <?= $ativo ? 'aria-current="page"' : '' ?>>
            <i class="bi <?= $t['icone'] ?>" aria-hidden="true"></i> <?= e($t['nome']) ?>
        </a>
    <?php endforeach; ?>
</nav>

<!-- ======================================================
     ESTATÍSTICAS COM WEB WORKER (thread separada no navegador)
     ====================================================== -->
<section class="cartao mb-3 p-3 p-md-4" aria-labelledby="estatTitulo">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h2 class="h5 mb-1" id="estatTitulo"><i class="bi bi-bar-chart-line" aria-hidden="true"></i> Estatísticas das intenções</h2>
            <p class="texto-secundario small mb-0">
                Cálculo pesado (simulado). Enquanto calcula, tente digitar na busca ou abrir um "Excluir" da lista.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-principal" id="estatComWorker">
                <i class="bi bi-cpu" aria-hidden="true"></i> Calcular com Web Worker
            </button>
            <button type="button" class="btn btn-suave" id="estatSemWorker">
                <i class="bi bi-hourglass" aria-hidden="true"></i> Calcular sem worker (trava)
            </button>
            <button type="button" class="btn btn-outline-secondary" id="estatCancelar" hidden>
                <i class="bi bi-stop-circle" aria-hidden="true"></i> Cancelar
            </button>
        </div>
    </div>

    <!-- Prova de que a página está respondendo: atualizado pelo JavaScript a cada 100 ms -->
    <div class="d-flex flex-wrap gap-3 align-items-center mt-3 small">
        <span><i class="bi bi-activity" aria-hidden="true"></i> Página respondendo: <strong id="estatRelogio" class="font-monospace">0.0 s</strong></span>
        <span>Maior travamento da tela: <strong id="estatTravamento" class="font-monospace">0 ms</strong></span>
    </div>

    <div class="progress mt-2" role="progressbar" aria-label="Progresso do cálculo" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" id="estatBarra" hidden style="height:10px">
        <div class="progress-bar" style="width:0%;background:var(--cat-primaria)"></div>
    </div>
    <p class="small mt-2 mb-0" id="estatSituacao" role="status" aria-live="polite"></p>

    <div id="estatResultado" class="row g-2 mt-1" hidden></div>
</section>

<section class="cartao">
    <div class="barra-ferramentas">
        <div class="campo-busca">
            <i class="bi bi-search" aria-hidden="true"></i>
            <label for="busca" class="visually-hidden">Buscar intenção</label>
            <input type="search" id="busca" class="form-control" placeholder="Buscar por intenção, fiel ou missa…  (atalho: /)"
                   data-busca="#tabela" data-contador="#contador">
        </div>
        <span class="contador"><span id="contador"><?= count($rows) ?></span> intenção(ões)</span>
    </div>

    <?php if ($rows): ?>
        <div class="table-responsive">
            <table class="table tabela" id="tabela">
                <caption class="visually-hidden">Lista de intenções</caption>
                <thead>
                    <tr>
                        <th scope="col">Intenção</th>
                        <th scope="col" class="ocultar-tablet">Missa</th>
                        <th scope="col" class="ocultar-celular">Pedida por</th>
                        <th scope="col" class="col-acoes">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $r): $solicitante = $r->nome_usuario ?: $r->nome_Solicitante; ?>
                        <tr data-linha <?= $r->status === 'R' ? 'style="opacity:.65"' : '' ?>>
                            <td>
                                <div class="d-flex flex-wrap gap-1 mb-1"><?= seloIntencao($r->tipo_Intencao) ?> <?= seloStatus($r->status) ?></div>
                                <?= e($r->nome_Descricao) ?>
                            </td>
                            <td class="ocultar-tablet">
                                <?php if ($r->nome_Evento): ?>
                                    <a href="lista_missa.php?id_Evento=<?= (int) $r->id_Evento ?>"><?= e(rotuloMissa($r)) ?></a>
                                <?php else: ?>
                                    <span class="texto-secundario">A definir</span>
                                <?php endif; ?>
                            </td>
                            <td class="ocultar-celular">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar" aria-hidden="true"><?= e(iniciais($solicitante)) ?></span>
                                    <div>
                                        <?= e($solicitante) ?>
                                        <div class="texto-secundario small">
                                            <?php if ($r->origem === 'O'): ?><i class="bi bi-globe2" aria-hidden="true"></i> Online<?php else: ?><i class="bi bi-building" aria-hidden="true"></i> Secretaria<?php endif; ?>
                                            · <?= dataBR($r->data_Pedido) ?>
                                            <?php if (!$r->nome_usuario && $r->contato_Solicitante): ?><br><?= e($r->contato_Solicitante) ?><?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="col-acoes">
                                <?php if ($r->status === 'P'): ?>
                                    <form method="post" action="status.php" class="d-inline">
                                        <?= campoCsrf() ?>
                                        <input type="hidden" name="id" value="<?= (int) $r->id_Intencao ?>">
                                        <button name="status" value="A" class="btn btn-acao" aria-label="Aprovar intenção <?= (int) $r->id_Intencao ?>">
                                            <i class="bi bi-check-lg" aria-hidden="true"></i> <span class="rotulo">Aprovar</span>
                                        </button>
                                        <button name="status" value="R" class="btn btn-acao excluir" aria-label="Recusar intenção <?= (int) $r->id_Intencao ?>" title="Recusar">
                                            <i class="bi bi-x-lg" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                                <a href="editar.php?id_Intencao=<?= (int) $r->id_Intencao ?>" class="btn btn-acao" aria-label="Editar intenção <?= (int) $r->id_Intencao ?>">
                                    <i class="bi bi-pencil" aria-hidden="true"></i> <span class="rotulo">Editar</span>
                                </a>
                                <button type="button" class="btn btn-acao excluir"
                                        data-excluir="excluir.php" data-id="<?= (int) $r->id_Intencao ?>"
                                        data-nome="<?= e(tipoIntencao($r->tipo_Intencao)['nome'] . ': ' . $r->nome_Descricao) ?>"
                                        aria-label="Excluir intenção <?= (int) $r->id_Intencao ?>">
                                    <i class="bi bi-trash3" aria-hidden="true"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="sem-resultado" hidden><td colspan="4" class="vazio"><i class="bi bi-search" aria-hidden="true"></i>Nenhuma intenção encontrada para essa busca.</td></tr>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="vazio">
            <i class="bi bi-chat-heart" aria-hidden="true"></i>
            <h3><?= $filtroStatus === 'P' ? 'Nenhum pedido aguardando' : 'Nenhuma intenção encontrada' ?></h3>
            <p><?= $filtroStatus === 'P' ? 'Todos os pedidos online já foram analisados.' : 'Registre o primeiro pedido de oração da comunidade.' ?></p>
            <a href="formulario.php" class="btn btn-principal"><i class="bi bi-plus-lg" aria-hidden="true"></i> Nova intenção</a>
        </div>
    <?php endif; ?>
</section>

<!-- Mesmo cálculo do worker, carregado na página só para o modo "sem worker" -->
<script src="../assets/js/estatisticas_calculo.js"></script>
<script>
(function () {
    var INTENCOES = <?= json_encode($dadosEstatistica, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>;
    var NOMES = <?= json_encode($nomesEstatistica, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>;

    var btnCom = document.getElementById('estatComWorker');
    var btnSem = document.getElementById('estatSemWorker');
    var btnCancelar = document.getElementById('estatCancelar');
    var barra = document.getElementById('estatBarra');
    var situacao = document.getElementById('estatSituacao');
    var resultado = document.getElementById('estatResultado');
    var relogio = document.getElementById('estatRelogio');
    var travamento = document.getElementById('estatTravamento');

    var worker = null;
    var calculando = false;
    var maiorTravamento = 0;

    // ---------- relógio: se ele parar, a página travou ----------
    var inicioRelogio = Date.now();
    var ultimoTique = Date.now();
    setInterval(function () {
        var agora = Date.now();
        var intervalo = agora - ultimoTique - 100; // atraso além dos 100 ms esperados
        ultimoTique = agora;
        relogio.textContent = ((agora - inicioRelogio) / 1000).toFixed(1) + ' s';
        if (calculando) {
            maiorTravamento = Math.max(maiorTravamento, intervalo);
            travamento.textContent = Math.max(0, Math.round(maiorTravamento)) + ' ms';
        }
    }, 100);

    function comecar(texto) {
        calculando = true;
        maiorTravamento = 0;
        travamento.textContent = '0 ms';
        btnCom.disabled = btnSem.disabled = true;
        resultado.hidden = true;
        barra.hidden = false;
        mostrarProgresso(0);
        situacao.textContent = texto;
    }

    function terminar() {
        calculando = false;
        btnCom.disabled = btnSem.disabled = false;
        btnCancelar.hidden = true;
        barra.hidden = true;
        worker = null;
    }

    function mostrarProgresso(p) {
        barra.setAttribute('aria-valuenow', p);
        barra.firstElementChild.style.width = p + '%';
    }

    // ---------- COM worker: o cálculo vai para outra thread ----------
    btnCom.addEventListener('click', function () {
        if (!window.Worker) {
            situacao.textContent = 'Este navegador não suporta Web Workers.';
            return;
        }
        comecar('Calculando no Web Worker… a página continua livre.');
        btnCancelar.hidden = false;

        worker = new Worker('../assets/js/estatisticas_worker.js');
        worker.onmessage = function (e) {
            if (e.data.tipo === 'progresso') {
                mostrarProgresso(e.data.valor);
            } else if (e.data.tipo === 'fim') {
                worker.terminate();
                terminar();
                mostrarResultado(e.data.resultado, 'com Web Worker');
            }
        };
        worker.onerror = function (e) {
            terminar();
            situacao.textContent = 'Erro no worker: ' + e.message;
        };
        worker.postMessage(INTENCOES); // envia uma cópia dos dados para a thread
    });

    btnCancelar.addEventListener('click', function () {
        if (worker) worker.terminate(); // encerra a thread na hora
        terminar();
        situacao.textContent = 'Cálculo cancelado.';
    });

    // ---------- SEM worker: o cálculo roda na thread da página ----------
    btnSem.addEventListener('click', function () {
        comecar('Calculando na própria página… a tela vai congelar.');
        // espera a tela desenhar a mensagem antes de travar
        setTimeout(function () {
            var t0 = Date.now();
            var r = calcularEstatisticas(INTENCOES, null);
            // durante o cálculo o relógio não roda: o tempo todo foi travamento
            maiorTravamento = Date.now() - t0;
            travamento.textContent = maiorTravamento + ' ms';
            terminar();
            mostrarResultado(r, 'sem worker');
        }, 50);
    });

    // ---------- mostra o resultado ----------
    function nome(grupo, chave) {
        return (NOMES[grupo] && NOMES[grupo][chave]) || chave;
    }

    function listaContagem(grupo, contagem) {
        return Object.keys(contagem).map(function (k) {
            return nome(grupo, k) + ': ' + contagem[k];
        }).join(' · ') || '—';
    }

    function mesBR(aaaamm) {
        if (!aaaamm) return '—';
        var p = aaaamm.chave.split('-');
        return p[1] + '/' + p[0] + ' (' + aaaamm.valor + ')';
    }

    function bloco(titulo, valor) {
        var col = document.createElement('div');
        col.className = 'col-sm-6 col-lg-4';
        var caixa = document.createElement('div');
        caixa.className = 'p-2 rounded h-100';
        caixa.style.border = '1px solid var(--cat-borda)';
        var t = document.createElement('div');
        t.className = 'texto-secundario small';
        t.textContent = titulo;
        var v = document.createElement('div');
        v.className = 'fw-semibold';
        v.textContent = valor;
        caixa.append(t, v);
        col.append(caixa);
        return col;
    }

    function mostrarResultado(r, modo) {
        resultado.replaceChildren(
            bloco('Total de intenções', r.total),
            bloco('Por situação', listaContagem('status', r.porStatus)),
            bloco('Por origem', listaContagem('origem', r.porOrigem) + ' (' + r.percentualOnline + '% online)'),
            bloco('Tipo mais pedido', r.tipoMaisPedido ? nome('tipos', r.tipoMaisPedido.chave) + ' (' + r.tipoMaisPedido.valor + ')' : '—'),
            bloco('Média por missa', r.mediaPorMissa.toFixed(1).replace('.', ',') + ' intenção(ões) em ' + r.qtdMissas + ' missa(s); ' + r.semMissa + ' sem missa'),
            bloco('Mês com mais pedidos', mesBR(r.mesMaisPedidos))
        );
        resultado.hidden = false;
        situacao.textContent = 'Pronto ' + modo + ' em ' + (r.tempoMs / 1000).toFixed(1).replace('.', ',') +
            ' s. Maior travamento da tela: ' + Math.max(0, Math.round(maiorTravamento)) + ' ms.';
    }
})();
</script>

<?php require '../includes/layout_rodape.php'; ?>
