<?php
// ==========================================================
// PÁGINA PÚBLICA: HORÁRIOS DE MISSA
// ==========================================================
require 'includes/funcoes.php';
require 'includes/auth.php';
require 'conexao.php';

// Horários fixos agrupados por dia da semana
$horarios = $conn->query("SELECT h.*, en.rua, en.numero, en.cidade, en.UF
                          FROM horario_missa h LEFT JOIN endereco en ON en.id_Endereco = h.id_Endereco
                          ORDER BY h.dia_Semana, h.hora")->fetchAll();
$porDia = [];
foreach ($horarios as $h) {
    $porDia[(int) $h->dia_Semana][] = $h;
}
$hojeDia = (int) date('w');

// Missas especiais (solenidades e datas fora da rotina)
$especiais = $conn->query("SELECT * FROM evento
                           WHERE tipo_Evento = 'Missa' AND data_evento >= CURDATE()
                           ORDER BY data_evento, hora_evento LIMIT 6")->fetchAll();

$titulo = 'Horários de missa';
require 'includes/layout_topo.php';
cabecalhoPagina('Horários de Missa', 'Celebrações semanais na ' . NOME_PAROQUIA . '.', 'bi-clock',
    '<a class="btn btn-principal" href="pedir_intencao.php"><i class="bi bi-chat-heart" aria-hidden="true"></i> Pedir intenção</a>');
?>

<?php if ($porDia): ?>
    <div class="grade-horarios mb-3">
        <?php foreach ([0, 1, 2, 3, 4, 5, 6] as $dia): if (empty($porDia[$dia])) continue; ?>
            <section class="cartao dia-horario <?= $dia === $hojeDia ? 'hoje' : '' ?>" aria-label="<?= diasSemana()[$dia] ?>">
                <h2 class="h5 mb-2">
                    <?= diasSemana()[$dia] ?>
                    <?php if ($dia === $hojeDia): ?><span class="selo selo-hoje ms-1"><i class="bi bi-bell-fill" aria-hidden="true"></i> Hoje</span><?php endif; ?>
                </h2>
                <ul class="list-unstyled mb-0">
                    <?php foreach ($porDia[$dia] as $h): ?>
                        <li class="d-flex gap-2 align-items-baseline mb-1">
                            <strong class="hora"><?= horaBR($h->hora) ?></strong>
                            <span class="texto-secundario"><?= e($h->descricao ?? '') ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="cartao vazio"><i class="bi bi-clock" aria-hidden="true"></i><h3>Horários em atualização</h3><p>Consulte a secretaria paroquial.</p></div>
<?php endif; ?>

<div class="row g-4 mt-1">
    <div class="col-lg-7">
        <section class="cartao h-100" aria-labelledby="tEspeciais">
            <div class="cartao-cabecalho">
                <h2 id="tEspeciais"><i class="bi bi-stars" aria-hidden="true"></i> Missas especiais</h2>
                <a href="agenda.php?tipo=Missa" class="small">Ver na agenda <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
            <?php if ($especiais): ?>
                <ul class="lista-eventos">
                    <?php foreach ($especiais as $ev): $d = dataCurta($ev->data_evento); ?>
                        <li>
                            <span class="bloco-data" aria-hidden="true"><span class="mes"><?= $d['mes'] ?></span><span class="dia"><?= $d['dia'] ?></span></span>
                            <div>
                                <div class="fw-semibold"><?= e($ev->nome_Evento) ?></div>
                                <div class="texto-secundario small">
                                    <?= e(ucfirst(dataExtenso($ev->data_evento))) ?><?= $ev->hora_evento ? ' · <strong>' . horaBR($ev->hora_evento) . '</strong>' : '' ?>
                                </div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="cartao-corpo texto-secundario mb-0">Nenhuma missa especial agendada.</p>
            <?php endif; ?>
        </section>
    </div>

    <div class="col-lg-5">
        <section class="cartao cartao-corpo h-100" aria-labelledby="tInfo">
            <h2 id="tInfo" class="h4"><i class="bi bi-info-circle" aria-hidden="true"></i> Bom saber</h2>
            <ul class="mb-0">
                <li class="mb-2"><strong>Confissões:</strong> procure a secretaria para agendar.</li>
                <li class="mb-2"><strong>Feriados e solenidades:</strong> os horários podem mudar. Confira a <a href="agenda.php">agenda</a>.</li>
                <li class="mb-2"><strong>Intenções:</strong> peça com antecedência pelo <a href="pedir_intencao.php">formulário online</a>.</li>
                <li><strong>Local:</strong> Praça Pinheiro Machado · Centro · Santo Ângelo/RS.</li>
            </ul>
        </section>
    </div>
</div>

<?php require 'includes/layout_rodape.php'; ?>
