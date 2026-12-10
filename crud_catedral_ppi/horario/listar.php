<?php
require '../includes/admin.php';

$rows = $conn->query("SELECT h.*, en.rua, en.numero, en.cidade, en.UF FROM horario_missa h
                      LEFT JOIN endereco en ON en.id_Endereco = h.id_Endereco
                      ORDER BY h.dia_Semana, h.hora")->fetchAll();
$enderecos = $conn->query("SELECT * FROM endereco ORDER BY cidade, rua")->fetchAll();
$horario = null;

$titulo = 'Horários de missa';
require '../includes/layout_topo.php';
cabecalhoPagina('Horários fixos de missa', 'Programação semanal exibida no site público.', 'bi-clock',
    '<a class="btn btn-suave" href="../horarios.php" target="_blank"><i class="bi bi-globe2" aria-hidden="true"></i> Ver no site</a>');
?>

<div class="row g-4">
    <div class="col-lg-7">
        <section class="cartao">
            <?php if ($rows): ?>
                <div class="table-responsive">
                    <table class="table tabela">
                        <caption class="visually-hidden">Horários de missa</caption>
                        <thead><tr><th scope="col">Dia</th><th scope="col">Hora</th><th scope="col">Observação</th><th scope="col" class="col-acoes">Ações</th></tr></thead>
                        <tbody>
                            <?php $ultimoDia = null; foreach ($rows as $r): ?>
                                <tr>
                                    <td class="nome-principal"><?= $ultimoDia !== $r->dia_Semana ? diasSemana()[$r->dia_Semana] : '' ?></td>
                                    <td><strong><?= horaBR($r->hora) ?></strong></td>
                                    <td class="texto-secundario"><?= e($r->descricao ?: '—') ?></td>
                                    <td class="col-acoes">
                                        <a href="editar.php?id=<?= (int) $r->id_Horario ?>" class="btn btn-acao" aria-label="Editar horário de <?= diasSemana()[$r->dia_Semana] ?> às <?= horaBR($r->hora) ?>"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                                        <button type="button" class="btn btn-acao excluir" data-excluir="excluir.php" data-id="<?= (int) $r->id_Horario ?>"
                                                data-nome="<?= diasSemana()[$r->dia_Semana] ?> às <?= horaBR($r->hora) ?>" aria-label="Excluir horário de <?= diasSemana()[$r->dia_Semana] ?> às <?= horaBR($r->hora) ?>">
                                            <i class="bi bi-trash3" aria-hidden="true"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php $ultimoDia = $r->dia_Semana; endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="vazio"><i class="bi bi-clock" aria-hidden="true"></i><h3>Nenhum horário cadastrado</h3><p>Use o formulário ao lado.</p></div>
            <?php endif; ?>
        </section>
    </div>

    <div class="col-lg-5">
        <form method="post" action="salvar.php" class="cartao validar" novalidate>
            <?= campoCsrf() ?>
            <div class="cartao-cabecalho"><h2><i class="bi bi-plus-circle" aria-hidden="true"></i> Novo horário</h2></div>
            <div class="cartao-corpo"><?php require '_campos.php'; ?></div>
            <div class="rodape-form">
                <button type="submit" class="btn btn-principal"><i class="bi bi-check-lg" aria-hidden="true"></i> Adicionar</button>
            </div>
        </form>
    </div>
</div>

<?php require '../includes/layout_rodape.php'; ?>
