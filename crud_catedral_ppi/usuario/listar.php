<?php
require '../includes/admin.php';

// Filtro: ?lgpd=pendente mostra só quem ainda não deu consentimento
$soPendentes = ($_GET['lgpd'] ?? '') === 'pendente';

$sql = "SELECT u.*, en.cidade, en.UF,
               (SELECT COUNT(*) FROM intencao i WHERE i.id_Usuario = u.id_Usuario)       AS qtd_intencoes,
               (SELECT COUNT(*) FROM eclesiastico s WHERE s.id_Usuario = u.id_Usuario)   AS qtd_sacramentos
        FROM usuario u
        LEFT JOIN endereco en ON u.id_Endereco = en.id_Endereco"
     . ($soPendentes ? " WHERE u.consentimento_LGPD = 0" : "")
     . " ORDER BY u.nome";
$rows = $conn->query($sql)->fetchAll();

$titulo = 'Fiéis';
require '../includes/layout_topo.php';

cabecalhoPagina(
    'Fiéis e Usuários',
    $soPendentes ? 'Cadastros sem consentimento LGPD registrado.' : 'Pessoas da comunidade cadastradas no sistema.',
    'bi-people',
    '<a class="btn btn-principal" href="formulario.php"><i class="bi bi-person-plus" aria-hidden="true"></i> Novo fiel</a>'
);
?>

<ul class="nav nav-pills mb-3 gap-1" aria-label="Filtro">
    <li class="nav-item"><a class="nav-link <?= $soPendentes ? '' : 'active' ?>" href="listar.php"
        <?= $soPendentes ? 'style="color:var(--cat-texto)"' : 'aria-current="page" style="background:var(--cat-primaria)"' ?>><i class="bi bi-people" aria-hidden="true"></i> Todos</a></li>
    <li class="nav-item"><a class="nav-link <?= $soPendentes ? 'active' : '' ?>" href="?lgpd=pendente"
        <?= $soPendentes ? 'aria-current="page" style="background:var(--cat-primaria)"' : 'style="color:var(--cat-texto)"' ?>><i class="bi bi-shield-exclamation" aria-hidden="true"></i> Sem consentimento LGPD</a></li>
</ul>

<section class="cartao">
    <div class="barra-ferramentas">
        <div class="campo-busca">
            <i class="bi bi-search" aria-hidden="true"></i>
            <label for="busca" class="visually-hidden">Buscar fiel</label>
            <input type="search" id="busca" class="form-control" placeholder="Buscar por nome, e-mail ou cidade…  (atalho: /)"
                   data-busca="#tabela" data-contador="#contador">
        </div>
        <span class="contador"><span id="contador"><?= count($rows) ?></span> pessoa(s)</span>
    </div>

    <?php if ($rows): ?>
        <div class="table-responsive">
            <table class="table tabela" id="tabela">
                <caption class="visually-hidden">Lista de fiéis</caption>
                <thead>
                    <tr>
                        <th scope="col">Nome</th>
                        <th scope="col" class="ocultar-tablet">CPF <i class="bi bi-eye-slash" title="Mascarado (LGPD)" aria-label="mascarado"></i></th>
                        <th scope="col" class="ocultar-tablet">Cidade</th>
                        <th scope="col" class="ocultar-celular">Situação</th>
                        <th scope="col" class="col-acoes">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $r): ?>
                        <tr data-linha>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar" aria-hidden="true"><?= e(iniciais($r->nome)) ?></span>
                                    <div>
                                        <div class="nome-principal"><?= e($r->nome) ?></div>
                                        <div class="texto-secundario"><?= e($r->email) ?></div>
                                    </div>
                                </div>
                            </td>
                            <!-- LGPD: CPF completo só na tela de edição -->
                            <td class="ocultar-tablet" style="font-variant-numeric:tabular-nums"><?= cpfMascarado($r->CPF) ?></td>
                            <td class="ocultar-tablet"><?= $r->cidade ? e($r->cidade . '/' . $r->UF) : '<span class="texto-secundario">—</span>' ?></td>
                            <td class="ocultar-celular">
                                <div class="d-flex flex-wrap gap-1">
                                    <?php if ($r->tipo_Usuario === 'A'): ?>
                                        <span class="selo selo-admin"><i class="bi bi-shield-check" aria-hidden="true"></i> Administrador</span>
                                    <?php endif; ?>
                                    <?php if ($r->dizimista): ?>
                                        <span class="selo tipo-a"><i class="bi bi-coin" aria-hidden="true"></i> Dizimista</span>
                                    <?php endif; ?>
                                    <?php if ($r->qtd_sacramentos): ?>
                                        <span class="selo tipo-e"><i class="bi bi-journal-bookmark" aria-hidden="true"></i> <?= (int) $r->qtd_sacramentos ?> sacramento(s)</span>
                                    <?php endif; ?>
                                    <?php if (!$r->consentimento_LGPD): ?>
                                        <span class="selo tipo-d"><i class="bi bi-shield-exclamation" aria-hidden="true"></i> Sem consentimento</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="col-acoes">
                                <a href="editar.php?id_Usuario=<?= (int) $r->id_Usuario ?>" class="btn btn-acao" aria-label="Editar <?= e($r->nome) ?>">
                                    <i class="bi bi-pencil" aria-hidden="true"></i> <span class="rotulo">Editar</span>
                                </a>
                                <button type="button" class="btn btn-acao excluir"
                                        data-excluir="excluir.php" data-id="<?= (int) $r->id_Usuario ?>"
                                        data-nome="<?= e($r->nome) ?>" aria-label="Excluir <?= e($r->nome) ?>">
                                    <i class="bi bi-trash3" aria-hidden="true"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="sem-resultado" hidden><td colspan="5" class="vazio"><i class="bi bi-search" aria-hidden="true"></i>Ninguém encontrado para essa busca.</td></tr>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="vazio">
            <i class="bi bi-<?= $soPendentes ? 'shield-check' : 'people' ?>" aria-hidden="true"></i>
            <h3><?= $soPendentes ? 'Todos os cadastros têm consentimento' : 'Nenhum fiel cadastrado' ?></h3>
            <?php if (!$soPendentes): ?><a href="formulario.php" class="btn btn-principal"><i class="bi bi-person-plus" aria-hidden="true"></i> Cadastrar o primeiro</a><?php endif; ?>
        </div>
    <?php endif; ?>
</section>

<?php require '../includes/layout_rodape.php'; ?>
