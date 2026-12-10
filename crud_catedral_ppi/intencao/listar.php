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

<?php require '../includes/layout_rodape.php'; ?>
