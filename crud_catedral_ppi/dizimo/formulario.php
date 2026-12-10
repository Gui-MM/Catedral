<?php
require '../includes/admin.php';
require '../classes/Dizimo.php';

// Dizimistas primeiro, depois os demais fiéis
$usuarios = $conn->query("SELECT id_Usuario, nome, dizimista FROM usuario ORDER BY dizimista DESC, nome")->fetchAll();

$usuarioAtual = old('id_Usuario', $_GET['id_Usuario'] ?? '');
$competencia  = old('competencia', $_GET['competencia'] ?? date('Y-m'));
$formaAtual   = old('forma_Pagamento', 'Pix');

$titulo = 'Registrar dízimo';
require '../includes/layout_topo.php';
cabecalhoPagina('Registrar contribuição', 'Lançamento de dízimo de um fiel.', 'bi-coin');
?>

<form method="post" action="salvar.php" class="cartao validar" novalidate style="max-width:760px">
    <?= campoCsrf() ?>
    <div class="cartao-corpo">
        <div class="row g-3">
            <div class="col-12">
                <label for="id_Usuario" class="form-label">Dizimista <span class="obrigatorio" aria-hidden="true">*</span></label>
                <select name="id_Usuario" id="id_Usuario" class="form-select" required>
                    <option value="">Selecione…</option>
                    <optgroup label="Dizimistas">
                    <?php $grupoAberto = true; foreach ($usuarios as $u):
                        if (!$u->dizimista && $grupoAberto): $grupoAberto = false; ?>
                    </optgroup><optgroup label="Outros fiéis (serão marcados como dizimistas)">
                    <?php endif; ?>
                        <option value="<?= (int) $u->id_Usuario ?>" <?= (string) $usuarioAtual === (string) $u->id_Usuario ? 'selected' : '' ?>><?= e($u->nome) ?></option>
                    <?php endforeach; ?>
                    </optgroup>
                </select>
                <div class="invalid-feedback">Escolha o dizimista.</div>
            </div>
            <div class="col-sm-6">
                <label for="competencia" class="form-label">Mês de referência <span class="obrigatorio" aria-hidden="true">*</span></label>
                <input type="month" name="competencia" id="competencia" class="form-control" required value="<?= e($competencia) ?>">
            </div>
            <div class="col-sm-6">
                <label for="valor" class="form-label">Valor (R$) <span class="obrigatorio" aria-hidden="true">*</span></label>
                <div class="input-group">
                    <span class="input-group-text">R$</span>
                    <input type="text" inputmode="decimal" name="valor" id="valor" class="form-control" required
                           pattern="(\d{1,3}(\.\d{3})+|\d{1,7})([.,]\d{1,2})?" placeholder="50,00" value="<?= e(old('valor')) ?>">
                    <div class="invalid-feedback">Informe um valor, ex.: 50,00</div>
                </div>
            </div>
            <div class="col-sm-6">
                <label for="data_Pagamento" class="form-label">Data do pagamento <span class="obrigatorio" aria-hidden="true">*</span></label>
                <input type="date" name="data_Pagamento" id="data_Pagamento" class="form-control" required max="<?= date('Y-m-d') ?>"
                       value="<?= e(old('data_Pagamento', date('Y-m-d'))) ?>">
            </div>
            <div class="col-sm-6">
                <span class="form-label d-block">Forma de pagamento</span>
                <div class="d-flex flex-wrap gap-1" role="radiogroup" aria-label="Forma de pagamento">
                    <?php foreach (Dizimo::formas() as $f): ?>
                        <input type="radio" class="btn-check" name="forma_Pagamento" id="f_<?= e($f) ?>" value="<?= e($f) ?>" <?= $formaAtual === $f ? 'checked' : '' ?>>
                        <label class="btn btn-outline-secondary btn-sm" for="f_<?= e($f) ?>"><?= e($f) ?></label>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="rodape-form">
        <a href="listar.php" class="btn btn-suave"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar</a>
        <button type="submit" class="btn btn-principal"><i class="bi bi-check-lg" aria-hidden="true"></i> Registrar</button>
    </div>
</form>

<?php require '../includes/layout_rodape.php'; ?>
