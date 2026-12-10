<?php
// ==========================================================
// CAMPOS DO REGISTRO SACRAMENTAL
// Espera: $eclesiastico (objeto Eclesiastico ou null), $usuarios
// Os rótulos de padrinho/madrinha mudam conforme o sacramento
// (no Matrimônio viram testemunhas e aparece o cônjuge).
// ==========================================================
$v = function ($campo, $getter, $padrao = '') use ($eclesiastico) {
    return old($campo, $eclesiastico ? $eclesiastico->$getter() : $padrao);
};
$tipoAtual = $v('tipo_Sacramento', 'getTipoSacramento', $_GET['tipo'] ?? 'B');
if (!isset(tiposSacramento()[$tipoAtual])) {
    $tipoAtual = 'B';
}
$cfg = tipoSacramento($tipoAtual);

// Campo de texto padrão
$campo = function ($nome, $getter, $rotulo, $col = 'col-md-6', $extra = '') use ($v) {
    $obrig = strpos($extra, 'required') !== false;
    echo '<div class="' . $col . '"><label for="' . $nome . '" class="form-label" id="rot_' . $nome . '">' . $rotulo
        . ($obrig ? ' <span class="obrigatorio" aria-hidden="true">*</span>' : '') . '</label>'
        . '<input name="' . $nome . '" id="' . $nome . '" class="form-control" value="' . e($v($nome, $getter)) . '" ' . $extra . '>'
        . ($obrig ? '<div class="invalid-feedback">Campo obrigatório.</div>' : '') . '</div>';
};
?>

<h2 class="secao-form">Sacramento</h2>
<fieldset>
    <legend class="visually-hidden">Tipo de sacramento</legend>
    <div class="opcoes-tipo">
        <?php foreach (tiposSacramento() as $letra => $t): ?>
            <div class="<?= $t['classe'] ?>">
                <input type="radio" class="btn-check" name="tipo_Sacramento" id="sac<?= $letra ?>" value="<?= $letra ?>"
                       data-padrinho="<?= e($t['padrinho']) ?>" data-madrinha="<?= e($t['madrinha']) ?>"
                       <?= $tipoAtual === $letra ? 'checked' : '' ?> required>
                <label for="sac<?= $letra ?>"><i class="bi <?= $t['icone'] ?>" aria-hidden="true"></i> <?= e($t['nome']) ?></label>
            </div>
        <?php endforeach; ?>
    </div>
</fieldset>

<h2 class="secao-form">Registro no livro</h2>
<div class="row g-3">
    <?php
    $campo('livro', 'getLivro', 'Livro', 'col-4 col-md-2', 'maxlength="10" required');
    $campo('folha', 'getFolha', 'Folha', 'col-4 col-md-2', 'maxlength="10" required');
    $campo('termo', 'getTermo', 'Termo', 'col-4 col-md-2', 'maxlength="10" required');
    $campo('data_Sacramento', 'getDataSacramento', 'Data da celebração', 'col-md-3', 'type="date" required max="' . date('Y-m-d') . '"');
    $campo('pastor_celebrante', 'getPastorCelebrante', 'Celebrante', 'col-md-3', 'maxlength="100" required placeholder="Pe. / Diác. / Dom"');
    ?>
</div>

<h2 class="secao-form">Fiel</h2>
<div class="row g-3">
    <?php
    $campo('nome_Fiel', 'getNomeFiel', $tipoAtual === 'M' ? 'Noivo(a)' : 'Nome completo', 'col-md-6', 'maxlength="100" required');
    ?>
    <div class="col-md-6" id="grupoConjuge" <?= $tipoAtual === 'M' ? '' : 'hidden' ?>>
        <label for="nome_Conjuge" class="form-label">Cônjuge <span class="obrigatorio" aria-hidden="true">*</span></label>
        <input name="nome_Conjuge" id="nome_Conjuge" class="form-control" maxlength="100" value="<?= e($v('nome_Conjuge', 'getNomeConjuge')) ?>">
    </div>
    <?php
    $campo('data_Nascimento', 'getDataNascimento', 'Nascimento', 'col-md-3', 'type="date" max="' . date('Y-m-d') . '"');
    $campo('naturalidade', 'getNaturalidade', 'Naturalidade', 'col-md-3', 'maxlength="60" placeholder="Cidade/UF"');
    $campo('nome_Pai', 'getNomePai', 'Pai', 'col-md-6', 'maxlength="100"');
    $campo('nome_Mae', 'getNomeMae', 'Mãe', 'col-md-6', 'maxlength="100"');
    ?>
</div>

<h2 class="secao-form" id="tituloPadrinhos"><?= $tipoAtual === 'M' ? 'Testemunhas' : 'Padrinhos' ?></h2>
<div class="row g-3">
    <?php
    $campo('padrinho', 'getPadrinho', $cfg['padrinho'], 'col-md-6', 'maxlength="100"');
    $campo('madrinha', 'getMadrinha', $cfg['madrinha'], 'col-md-6', 'maxlength="100"');
    ?>
</div>

<h2 class="secao-form">Outras informações</h2>
<div class="row g-3">
    <div class="col-md-6">
        <label for="id_Usuario" class="form-label">Vincular ao cadastro do fiel</label>
        <select name="id_Usuario" id="id_Usuario" class="form-select" aria-describedby="ajudaVinculo">
            <option value="">Sem vínculo</option>
            <?php $uAtual = $v('id_Usuario', 'getIdUsuario');
            foreach ($usuarios as $u): ?>
                <option value="<?= (int) $u->id_Usuario ?>" <?= (string) $uAtual === (string) $u->id_Usuario ? 'selected' : '' ?>><?= e($u->nome) ?></option>
            <?php endforeach; ?>
        </select>
        <div class="form-text" id="ajudaVinculo">O fiel verá este sacramento na "Minha área".</div>
    </div>
    <?php $campo('observacoes', 'getObservacoes', 'Observações / anotações à margem', 'col-md-6', 'maxlength="255"'); ?>
</div>

<script>
// Ajusta os rótulos conforme o sacramento escolhido
document.querySelectorAll('input[name="tipo_Sacramento"]').forEach(function (r) {
    r.addEventListener('change', function () {
        var casamento = this.value === 'M';
        document.getElementById('rot_padrinho').textContent = this.dataset.padrinho;
        document.getElementById('rot_madrinha').textContent = this.dataset.madrinha;
        document.getElementById('tituloPadrinhos').textContent = casamento ? 'Testemunhas' : 'Padrinhos';
        document.getElementById('grupoConjuge').hidden = !casamento;
        document.getElementById('nome_Conjuge').required = casamento;
        document.getElementById('rot_nome_Fiel').firstChild.textContent = casamento ? 'Noivo(a) ' : 'Nome completo ';
    });
});
document.getElementById('nome_Conjuge').required = document.getElementById('sacM').checked;
</script>
