<?php
require '../includes/admin.php';

// Filtro por sacramento (?tipo=B)
$tipos = tiposSacramento();
$filtro = isset($_GET['tipo'], $tipos[$_GET['tipo']]) ? $_GET['tipo'] : '';

$sql = "SELECT ec.*, u.nome AS nome_usuario
        FROM eclesiastico ec
        LEFT JOIN usuario u ON u.id_Usuario = ec.id_Usuario"
     . ($filtro ? " WHERE ec.tipo_Sacramento = :tipo" : '')
     . " ORDER BY ec.data_Sacramento DESC";
$stm = $conn->prepare($sql);
$stm->execute($filtro ? [':tipo' => $filtro] : []);
$rows = $stm->fetchAll();

$contagem = $conn->query("SELECT tipo_Sacramento, COUNT(*) FROM eclesiastico GROUP BY tipo_Sacramento")->fetchAll(PDO::FETCH_KEY_PAIR);

$titulo = 'Livro de Sacramentos';
require '../includes/layout_topo.php';

cabecalhoPagina(
    'Livro de Sacramentos',
    'Registros de Batismo, Primeira Eucaristia, Crisma e Matrimônio.',
    'bi-journal-bookmark',
    '<a class="btn btn-principal" href="formulario.php' . ($filtro ? '?tipo=' . $filtro : '') . '"><i class="bi bi-plus-lg" aria-hidden="true"></i> Novo registro</a>'
);
?>

<ul class="nav nav-pills mb-3 gap-1" aria-label="Filtrar por sacramento">
    <li class="nav-item">
        <a class="nav-link <?= $filtro ? '' : 'active' ?>" href="listar.php" <?= $filtro ? 'style="color:var(--cat-texto)"' : 'aria-current="page" style="background:var(--cat-primaria)"' ?>>
            <i class="bi bi-journals" aria-hidden="true"></i> Todos
        </a>
    </li>
    <?php foreach ($tipos as $letra => $t): $ativo = $filtro === $letra; ?>
        <li class="nav-item">
            <a class="nav-link <?= $ativo ? 'active' : '' ?>" href="?tipo=<?= $letra ?>"
               <?= $ativo ? 'aria-current="page" style="background:var(--cat-primaria)"' : 'style="color:var(--cat-texto)"' ?>>
                <i class="bi <?= $t['icone'] ?>" aria-hidden="true"></i> <?= $t['nome'] ?>
                <span class="badge rounded-pill text-bg-light border ms-1"><?= (int) ($contagem[$letra] ?? 0) ?></span>
            </a>
        </li>
    <?php endforeach; ?>
</ul>

<section class="cartao">
    <div class="barra-ferramentas">
        <div class="campo-busca">
            <i class="bi bi-search" aria-hidden="true"></i>
            <label for="busca" class="visually-hidden">Buscar registro</label>
            <input type="search" id="busca" class="form-control" placeholder="Buscar por nome, pais, padrinhos, celebrante…  (atalho: /)"
                   data-busca="#tabela" data-contador="#contador">
        </div>
        <span class="contador"><span id="contador"><?= count($rows) ?></span> registro(s)</span>
    </div>

    <?php if ($rows): ?>
        <div class="table-responsive">
            <table class="table tabela" id="tabela">
                <caption class="visually-hidden">Registros sacramentais</caption>
                <thead>
                    <tr>
                        <th scope="col">Registro</th>
                        <th scope="col">Fiel</th>
                        <th scope="col" class="ocultar-tablet">Pais / Padrinhos</th>
                        <th scope="col" class="ocultar-celular">Celebração</th>
                        <th scope="col" class="col-acoes">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $r): $t = tipoSacramento($r->tipo_Sacramento); ?>
                        <tr data-linha>
                            <td>
                                <?= seloSacramento($r->tipo_Sacramento) ?>
                                <div class="texto-secundario small mt-1 text-nowrap">L. <?= e($r->livro) ?> · Fl. <?= e($r->folha) ?> · T. <?= e($r->termo) ?></div>
                            </td>
                            <td>
                                <div class="nome-principal"><?= e($r->nome_Fiel) ?><?= $r->nome_Conjuge ? ' <span class="texto-secundario">&amp;</span> ' . e($r->nome_Conjuge) : '' ?></div>
                                <?php if ($r->nome_usuario): ?>
                                    <div class="texto-secundario small"><i class="bi bi-link-45deg" aria-hidden="true"></i> Cadastro: <?= e($r->nome_usuario) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="ocultar-tablet small">
                                <?php if ($r->nome_Pai || $r->nome_Mae): ?>
                                    <div><span class="texto-secundario">Pais:</span> <?= e(implode(' e ', array_filter([$r->nome_Pai, $r->nome_Mae]))) ?></div>
                                <?php endif; ?>
                                <?php if ($r->padrinho || $r->madrinha): ?>
                                    <div><span class="texto-secundario"><?= $r->tipo_Sacramento === 'M' ? 'Testemunhas' : 'Padrinhos' ?>:</span> <?= e(implode(' e ', array_filter([$r->padrinho, $r->madrinha]))) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="ocultar-celular">
                                <div><?= dataBR($r->data_Sacramento) ?></div>
                                <div class="texto-secundario small"><?= e($r->pastor_celebrante) ?></div>
                            </td>
                            <td class="col-acoes">
                                <a href="certidao.php?id=<?= (int) $r->id_Eclesiastico ?>" class="btn btn-acao" target="_blank"
                                   aria-label="Emitir certidão de <?= e($t['nome']) ?> de <?= e($r->nome_Fiel) ?> (abre em nova aba)">
                                    <i class="bi bi-file-earmark-text" aria-hidden="true"></i> <span class="rotulo">Certidão</span>
                                </a>
                                <a href="editar.php?id_Eclesiastico=<?= (int) $r->id_Eclesiastico ?>" class="btn btn-acao" aria-label="Editar registro de <?= e($r->nome_Fiel) ?>">
                                    <i class="bi bi-pencil" aria-hidden="true"></i>
                                </a>
                                <button type="button" class="btn btn-acao excluir"
                                        data-excluir="excluir.php" data-id="<?= (int) $r->id_Eclesiastico ?>"
                                        data-nome="<?= e($t['nome'] . ' de ' . $r->nome_Fiel . ' – Livro ' . $r->livro . ', fl. ' . $r->folha . ', termo ' . $r->termo) ?>"
                                        aria-label="Excluir registro de <?= e($r->nome_Fiel) ?>">
                                    <i class="bi bi-trash3" aria-hidden="true"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="sem-resultado" hidden><td colspan="5" class="vazio"><i class="bi bi-search" aria-hidden="true"></i>Nenhum registro encontrado.</td></tr>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="vazio">
            <i class="bi bi-journal" aria-hidden="true"></i>
            <h3>Nenhum registro<?= $filtro ? ' de ' . mb_strtolower($tipos[$filtro]['nome']) : '' ?></h3>
            <a href="formulario.php<?= $filtro ? '?tipo=' . $filtro : '' ?>" class="btn btn-principal"><i class="bi bi-plus-lg" aria-hidden="true"></i> Novo registro</a>
        </div>
    <?php endif; ?>
</section>

<?php require '../includes/layout_rodape.php'; ?>
