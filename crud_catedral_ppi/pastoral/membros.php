<?php
// ==========================================================
// MEMBROS DE UMA PASTORAL: listar, adicionar e remover
// ==========================================================
require '../includes/admin.php';

$id = (int) ($_GET['id'] ?? $_POST['id_Pastoral'] ?? 0);
$stm = $conn->prepare("SELECT * FROM pastoral WHERE id_Pastoral = :id");
$stm->execute([':id' => $id]);
$pastoral = $stm->fetch();
if (!$pastoral) {
    flash('aviso', 'Pastoral não encontrada.');
    redirecionar('listar.php');
}

// ---------- ações ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idUsuario = (int) ($_POST['id_Usuario'] ?? 0);

    if (($_POST['acao'] ?? '') === 'adicionar' && $idUsuario) {
        $funcao = trim($_POST['funcao'] ?? '') ?: 'Membro';
        $stmt = $conn->prepare("INSERT INTO pastoral_membro (id_Pastoral, id_Usuario, funcao, data_Entrada)
                                VALUES (:p, :u, :f, CURDATE())
                                ON DUPLICATE KEY UPDATE funcao = VALUES(funcao)");
        $stmt->execute([':p' => $id, ':u' => $idUsuario, ':f' => mb_substr($funcao, 0, 40)]);
        flash('sucesso', 'Membro adicionado.');
    }

    if (($_POST['acao'] ?? '') === 'remover' && $idUsuario) {
        $stmt = $conn->prepare("DELETE FROM pastoral_membro WHERE id_Pastoral = :p AND id_Usuario = :u");
        $stmt->execute([':p' => $id, ':u' => $idUsuario]);
        flash('sucesso', 'Membro removido da pastoral.');
    }
    redirecionar('membros.php?id=' . $id);
}

// ---------- dados ----------
$stm = $conn->prepare("SELECT m.*, u.nome, u.email, u.telefone FROM pastoral_membro m
                       JOIN usuario u ON u.id_Usuario = m.id_Usuario
                       WHERE m.id_Pastoral = :id ORDER BY (m.funcao LIKE 'Coord%') DESC, u.nome");
$stm->execute([':id' => $id]);
$membros = $stm->fetchAll();

$stm = $conn->prepare("SELECT id_Usuario, nome FROM usuario
                       WHERE id_Usuario NOT IN (SELECT id_Usuario FROM pastoral_membro WHERE id_Pastoral = :id)
                       ORDER BY nome");
$stm->execute([':id' => $id]);
$disponiveis = $stm->fetchAll();

$titulo = 'Membros – ' . $pastoral->nome;
require '../includes/layout_topo.php';
cabecalhoPagina($pastoral->nome, count($membros) . ' membro(s)' . ($pastoral->encontros ? ' · ' . $pastoral->encontros : ''), $pastoral->icone,
    '<a class="btn btn-suave" href="listar.php"><i class="bi bi-arrow-left" aria-hidden="true"></i> Pastorais</a>');
?>

<div class="row g-4">
    <div class="col-lg-8">
        <section class="cartao">
            <?php if ($membros): ?>
                <div class="table-responsive">
                    <table class="table tabela">
                        <caption class="visually-hidden">Membros da pastoral</caption>
                        <thead><tr><th scope="col">Membro</th><th scope="col">Função</th><th scope="col" class="ocultar-celular">Desde</th><th scope="col" class="col-acoes">Ações</th></tr></thead>
                        <tbody>
                            <?php foreach ($membros as $m): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="avatar" aria-hidden="true"><?= e(iniciais($m->nome)) ?></span>
                                            <div><div class="nome-principal"><?= e($m->nome) ?></div>
                                                <div class="texto-secundario small"><?= e($m->telefone ?: $m->email) ?></div></div>
                                        </div>
                                    </td>
                                    <td><?= stripos($m->funcao, 'coord') === 0 ? '<span class="selo selo-admin"><i class="bi bi-star-fill" aria-hidden="true"></i> ' . e($m->funcao) . '</span>' : e($m->funcao) ?></td>
                                    <td class="ocultar-celular"><?= dataBR($m->data_Entrada) ?></td>
                                    <td class="col-acoes">
                                        <form method="post" onsubmit="return confirm('Remover <?= e(addslashes($m->nome)) ?> desta pastoral?');">
                                            <?= campoCsrf() ?>
                                            <input type="hidden" name="id_Pastoral" value="<?= $id ?>">
                                            <input type="hidden" name="id_Usuario" value="<?= (int) $m->id_Usuario ?>">
                                            <button name="acao" value="remover" class="btn btn-acao excluir" aria-label="Remover <?= e($m->nome) ?>"><i class="bi bi-person-dash" aria-hidden="true"></i> <span class="rotulo">Remover</span></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="vazio"><i class="bi bi-people" aria-hidden="true"></i><h3>Nenhum membro ainda</h3><p>Adicione pelo formulário ao lado.</p></div>
            <?php endif; ?>
        </section>
    </div>

    <div class="col-lg-4">
        <form method="post" class="cartao">
            <?= campoCsrf() ?>
            <input type="hidden" name="id_Pastoral" value="<?= $id ?>">
            <div class="cartao-cabecalho"><h2><i class="bi bi-person-plus" aria-hidden="true"></i> Adicionar membro</h2></div>
            <div class="cartao-corpo">
                <div class="mb-3">
                    <label for="id_Usuario" class="form-label">Fiel</label>
                    <select name="id_Usuario" id="id_Usuario" class="form-select" required>
                        <option value="">Selecione…</option>
                        <?php foreach ($disponiveis as $u): ?>
                            <option value="<?= (int) $u->id_Usuario ?>"><?= e($u->nome) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="funcao" class="form-label">Função</label>
                    <input name="funcao" id="funcao" class="form-control" maxlength="40" list="funcoes" placeholder="Membro">
                    <datalist id="funcoes">
                        <option value="Coordenador(a)"><option value="Vice-coordenador(a)"><option value="Secretário(a)">
                        <option value="Membro"><option value="Leitor(a)"><option value="Catequista"><option value="Ministro(a) da Eucaristia">
                    </datalist>
                </div>
            </div>
            <div class="rodape-form"><button name="acao" value="adicionar" class="btn btn-principal"><i class="bi bi-plus-lg" aria-hidden="true"></i> Adicionar</button></div>
        </form>
    </div>
</div>

<?php require '../includes/layout_rodape.php'; ?>
