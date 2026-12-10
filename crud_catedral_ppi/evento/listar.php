<?php
require '../includes/admin.php';

// Abas: todos | proximos | realizados
$periodo = $_GET['periodo'] ?? 'todos';
$where = '';
if ($periodo === 'proximos') {
    $where = 'WHERE ev.data_evento >= CURDATE()';
} elseif ($periodo === 'realizados') {
    $where = 'WHERE ev.data_evento < CURDATE()';
} else {
    $periodo = 'todos';
}

// Próximos primeiro (do mais perto ao mais longe), depois os já realizados (do mais recente ao mais antigo)
$sql = "SELECT ev.*, en.rua, en.numero, en.bairro, en.cidade, en.UF,
               (SELECT COUNT(*) FROM intencao i WHERE i.id_Evento = ev.id_Evento AND i.status = 'A') AS qtd_intencoes
        FROM evento ev
        LEFT JOIN endereco en ON ev.id_Endereco = en.id_Endereco
        $where
        ORDER BY (ev.data_evento < CURDATE()),
                 CASE WHEN ev.data_evento >= CURDATE() THEN ev.data_evento END ASC,
                 ev.data_evento DESC, ev.hora_evento";
$rows = $conn->query($sql)->fetchAll();

$hoje = date('Y-m-d');

$titulo = 'Eventos';
require '../includes/layout_topo.php';

cabecalhoPagina(
    'Agenda de Eventos',
    'Missas, celebrações, encontros e atividades pastorais.',
    'bi-calendar-event',
    '<a class="btn btn-principal" href="formulario.php"><i class="bi bi-plus-lg" aria-hidden="true"></i> Novo evento</a>'
);
?>

<ul class="nav nav-pills mb-3 gap-1" aria-label="Período">
    <?php foreach (['todos' => ['Todos', 'bi-list-ul'], 'proximos' => ['Próximos', 'bi-hourglass-split'], 'realizados' => ['Realizados', 'bi-check2-circle']] as $chave => $aba): ?>
        <li class="nav-item">
            <a class="nav-link <?= $periodo === $chave ? 'active' : '' ?>" href="?periodo=<?= $chave ?>"
               <?= $periodo === $chave ? 'aria-current="page" style="background:var(--cat-primaria)"' : 'style="color:var(--cat-texto)"' ?>>
                <i class="bi <?= $aba[1] ?>" aria-hidden="true"></i> <?= $aba[0] ?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>

<section class="cartao">
    <div class="barra-ferramentas">
        <div class="campo-busca">
            <i class="bi bi-search" aria-hidden="true"></i>
            <label for="busca" class="visually-hidden">Buscar evento</label>
            <input type="search" id="busca" class="form-control" placeholder="Buscar por nome ou local…  (atalho: /)"
                   data-busca="#tabela" data-contador="#contador">
        </div>
        <span class="contador"><span id="contador"><?= count($rows) ?></span> evento(s)</span>
    </div>

    <?php if ($rows): ?>
        <div class="table-responsive">
            <table class="table tabela" id="tabela">
                <caption class="visually-hidden">Lista de eventos</caption>
                <thead>
                    <tr>
                        <th scope="col">Data</th>
                        <th scope="col">Evento</th>
                        <th scope="col" class="ocultar-tablet">Local</th>
                        <th scope="col" class="ocultar-celular">Situação</th>
                        <th scope="col" class="col-acoes">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $r):
                        $d = dataCurta($r->data_evento);
                        if (!$r->data_evento) {
                            $situacao = '<span class="selo selo-passado"><i class="bi bi-question-circle" aria-hidden="true"></i> Sem data</span>';
                        } elseif ($r->data_evento === $hoje) {
                            $situacao = '<span class="selo selo-hoje"><i class="bi bi-bell-fill" aria-hidden="true"></i> Hoje</span>';
                        } elseif ($r->data_evento > $hoje) {
                            $situacao = '<span class="selo selo-futuro"><i class="bi bi-hourglass-split" aria-hidden="true"></i> Próximo</span>';
                        } else {
                            $situacao = '<span class="selo selo-passado"><i class="bi bi-check2-circle" aria-hidden="true"></i> Realizado</span>';
                        } ?>
                        <tr data-linha <?= ($r->data_evento && $r->data_evento < $hoje) ? 'style="opacity:.78"' : '' ?>>
                            <td>
                                <span class="bloco-data" aria-hidden="true">
                                    <span class="mes"><?= $d['mes'] ?></span>
                                    <span class="dia"><?= $d['dia'] ?></span>
                                </span>
                                <span class="visually-hidden"><?= dataBR($r->data_evento) ?></span>
                            </td>
                            <td>
                                <div class="nome-principal"><?= e($r->nome_Evento) ?></div>
                                <div class="texto-secundario">
                                    <i class="bi <?= tiposEvento()[$r->tipo_Evento] ?? 'bi-calendar-event' ?>" aria-hidden="true"></i> <?= e($r->tipo_Evento) ?>
                                    · <?= dataBR($r->data_evento) ?>
                                    <?php if ($r->hora_evento): ?> · <i class="bi bi-clock" aria-hidden="true"></i> <?= horaBR($r->hora_evento) ?><?php endif; ?>
                                </div>
                                <?php if ($r->descricao): ?><div class="texto-secundario small text-truncate" style="max-width:380px"><?= e($r->descricao) ?></div><?php endif; ?>
                            </td>
                            <td class="ocultar-tablet">
                                <i class="bi bi-geo-alt texto-secundario" aria-hidden="true"></i> <?= e(enderecoLinha($r)) ?>
                                <?php if (!empty($r->bairro)): ?><div class="texto-secundario"><?= e($r->bairro) ?></div><?php endif; ?>
                            </td>
                            <td class="ocultar-celular"><?= $situacao ?></td>
                            <td class="col-acoes">
                                <?php if ($r->tipo_Evento === 'Missa'): ?>
                                    <a href="../intencao/lista_missa.php?id_Evento=<?= (int) $r->id_Evento ?>" class="btn btn-acao"
                                       title="Lista de intenções para o celebrante" aria-label="Lista de intenções de <?= e($r->nome_Evento) ?> (<?= (int) $r->qtd_intencoes ?>)">
                                        <i class="bi bi-printer" aria-hidden="true"></i> <span class="rotulo"><?= (int) $r->qtd_intencoes ?> intenç<?= $r->qtd_intencoes == 1 ? 'ão' : 'ões' ?></span>
                                    </a>
                                <?php endif; ?>
                                <a href="editar.php?id_Evento=<?= (int) $r->id_Evento ?>" class="btn btn-acao" aria-label="Editar <?= e($r->nome_Evento) ?>">
                                    <i class="bi bi-pencil" aria-hidden="true"></i> <span class="rotulo">Editar</span>
                                </a>
                                <button type="button" class="btn btn-acao excluir"
                                        data-excluir="excluir.php" data-id="<?= (int) $r->id_Evento ?>"
                                        data-nome="<?= e($r->nome_Evento . ' (' . dataBR($r->data_evento) . ')') ?>"
                                        aria-label="Excluir <?= e($r->nome_Evento) ?>">
                                    <i class="bi bi-trash3" aria-hidden="true"></i> <span class="rotulo">Excluir</span>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="sem-resultado" hidden><td colspan="5" class="vazio"><i class="bi bi-search" aria-hidden="true"></i>Nenhum evento encontrado para essa busca.</td></tr>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="vazio">
            <i class="bi bi-calendar-x" aria-hidden="true"></i>
            <h3>Nenhum evento <?= $periodo === 'realizados' ? 'realizado' : ($periodo === 'proximos' ? 'agendado' : 'cadastrado') ?></h3>
            <p>Cadastre missas, encontros e celebrações da Catedral.</p>
            <a href="formulario.php" class="btn btn-principal"><i class="bi bi-plus-lg" aria-hidden="true"></i> Novo evento</a>
        </div>
    <?php endif; ?>
</section>

<?php require '../includes/layout_rodape.php'; ?>
