<?php
require '../includes/admin.php';

// Mostra também onde cada endereço está sendo usado
$sql = "SELECT en.*,
               (SELECT COUNT(*) FROM usuario u WHERE u.id_Endereco = en.id_Endereco) AS qtd_usuarios,
               (SELECT COUNT(*) FROM evento ev WHERE ev.id_Endereco = en.id_Endereco) AS qtd_eventos
        FROM endereco en
        ORDER BY en.cidade, en.rua";
$rows = $conn->query($sql)->fetchAll();

$titulo = 'Endereços';
require '../includes/layout_topo.php';

cabecalhoPagina(
    'Endereços',
    'Locais de eventos e endereços dos fiéis.',
    'bi-geo-alt',
    '<a class="btn btn-principal" href="formulario.php"><i class="bi bi-plus-lg" aria-hidden="true"></i> Novo endereço</a>'
);
?>

<section class="cartao">
    <div class="barra-ferramentas">
        <div class="campo-busca">
            <i class="bi bi-search" aria-hidden="true"></i>
            <label for="busca" class="visually-hidden">Buscar endereço</label>
            <input type="search" id="busca" class="form-control" placeholder="Buscar por rua, bairro, cidade ou CEP…  (atalho: /)"
                   data-busca="#tabela" data-contador="#contador">
        </div>
        <span class="contador"><span id="contador"><?= count($rows) ?></span> endereço(s)</span>
    </div>

    <?php if ($rows): ?>
        <div class="table-responsive">
            <table class="table tabela" id="tabela">
                <caption class="visually-hidden">Lista de endereços</caption>
                <thead>
                    <tr>
                        <th scope="col">Endereço</th>
                        <th scope="col" class="ocultar-celular">Bairro</th>
                        <th scope="col" class="ocultar-tablet">Cidade/UF</th>
                        <th scope="col" class="ocultar-tablet">CEP</th>
                        <th scope="col" class="ocultar-celular">Em uso</th>
                        <th scope="col" class="col-acoes">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $r): ?>
                        <tr data-linha>
                            <td>
                                <div class="nome-principal"><?= e($r->rua) ?><?= $r->numero !== '' && $r->numero !== null ? ', ' . e($r->numero) : '' ?></div>
                            </td>
                            <td class="ocultar-celular"><?= e($r->bairro ?: '—') ?></td>
                            <td class="ocultar-tablet"><?= e($r->cidade . '/' . $r->UF) ?></td>
                            <td class="ocultar-tablet" style="font-variant-numeric:tabular-nums"><?= $r->CEP ? cepFormatado($r->CEP) : '—' ?></td>
                            <td class="ocultar-celular">
                                <div class="d-flex flex-wrap gap-1">
                                    <?php if ($r->qtd_eventos): ?>
                                        <span class="selo tipo-e"><i class="bi bi-calendar-event" aria-hidden="true"></i> <?= (int) $r->qtd_eventos ?> evento(s)</span>
                                    <?php endif; ?>
                                    <?php if ($r->qtd_usuarios): ?>
                                        <span class="selo tipo-a"><i class="bi bi-people" aria-hidden="true"></i> <?= (int) $r->qtd_usuarios ?> fiel(is)</span>
                                    <?php endif; ?>
                                    <?php if (!$r->qtd_eventos && !$r->qtd_usuarios): ?>
                                        <span class="texto-secundario">Não utilizado</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="col-acoes">
                                <a href="editar.php?id_Endereco=<?= (int) $r->id_Endereco ?>" class="btn btn-acao" aria-label="Editar <?= e($r->rua) ?>">
                                    <i class="bi bi-pencil" aria-hidden="true"></i> <span class="rotulo">Editar</span>
                                </a>
                                <button type="button" class="btn btn-acao excluir"
                                        data-excluir="excluir.php" data-id="<?= (int) $r->id_Endereco ?>"
                                        data-nome="<?= e(enderecoLinha($r)) ?>" aria-label="Excluir <?= e($r->rua) ?>">
                                    <i class="bi bi-trash3" aria-hidden="true"></i> <span class="rotulo">Excluir</span>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="sem-resultado" hidden><td colspan="6" class="vazio"><i class="bi bi-search" aria-hidden="true"></i>Nenhum endereço encontrado.</td></tr>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="vazio">
            <i class="bi bi-geo-alt" aria-hidden="true"></i>
            <h3>Nenhum endereço cadastrado</h3>
            <a href="formulario.php" class="btn btn-principal"><i class="bi bi-plus-lg" aria-hidden="true"></i> Novo endereço</a>
        </div>
    <?php endif; ?>
</section>

<?php require '../includes/layout_rodape.php'; ?>
