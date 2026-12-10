<?php
// Campos da pastoral. Espera: $pastoral (Pastoral ou null), $usuarios
$v = function ($campo, $getter, $padrao = '') use ($pastoral) {
    return old($campo, $pastoral ? $pastoral->$getter() : $padrao);
};
$iconeAtual = $v('icone', 'getIcone', 'bi-people');
$icones = ['bi-people' => 'Pessoas', 'bi-book' => 'Livro', 'bi-mortarboard' => 'Formação', 'bi-heart-pulse' => 'Saúde',
           'bi-droplet' => 'Batismo', 'bi-house-heart' => 'Família', 'bi-lightning-charge' => 'Juventude',
           'bi-music-note-beamed' => 'Música', 'bi-coin' => 'Dízimo', 'bi-megaphone' => 'Comunicação',
           'bi-basket' => 'Caridade', 'bi-flower1' => 'Oração'];
$ativa = !empty($_SESSION['old']) ? !empty($_SESSION['old']['ativa']) : ($pastoral ? $pastoral->getAtiva() : 1);
?>
<div class="row g-3">
    <div class="col-md-8">
        <label for="nome" class="form-label">Nome <span class="obrigatorio" aria-hidden="true">*</span></label>
        <input name="nome" id="nome" class="form-control" maxlength="80" required value="<?= e($v('nome', 'getNome')) ?>" placeholder="Ex.: Pastoral da Liturgia">
        <div class="invalid-feedback">Informe o nome.</div>
    </div>
    <div class="col-md-4 d-flex align-items-end">
        <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" role="switch" name="ativa" id="ativa" value="1" <?= $ativa ? 'checked' : '' ?>>
            <label class="form-check-label" for="ativa">Ativa (aparece no site)</label>
        </div>
    </div>
    <div class="col-12">
        <label for="descricao" class="form-label">Descrição</label>
        <textarea name="descricao" id="descricao" class="form-control" rows="2" maxlength="255"><?= e($v('descricao', 'getDescricao')) ?></textarea>
    </div>
    <div class="col-md-6">
        <label for="encontros" class="form-label">Encontros</label>
        <input name="encontros" id="encontros" class="form-control" maxlength="100" value="<?= e($v('encontros', 'getEncontros')) ?>" placeholder="Ex.: Terças, 19h30 – Salão Paroquial">
    </div>
    <div class="col-md-6">
        <label for="id_Coordenador" class="form-label">Coordenador(a)</label>
        <select name="id_Coordenador" id="id_Coordenador" class="form-select">
            <option value="">Não definido</option>
            <?php $cAtual = (string) $v('id_Coordenador', 'getIdCoordenador');
            foreach ($usuarios as $u): ?>
                <option value="<?= (int) $u->id_Usuario ?>" <?= $cAtual === (string) $u->id_Usuario ? 'selected' : '' ?>><?= e($u->nome) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-12">
        <span class="form-label d-block">Ícone</span>
        <div class="d-flex flex-wrap gap-2" role="radiogroup" aria-label="Ícone da pastoral">
            <?php foreach ($icones as $ic => $nomeIc): ?>
                <input type="radio" class="btn-check" name="icone" id="ic_<?= $ic ?>" value="<?= $ic ?>" <?= $iconeAtual === $ic ? 'checked' : '' ?>>
                <label class="btn btn-outline-secondary" for="ic_<?= $ic ?>" title="<?= $nomeIc ?>"><i class="bi <?= $ic ?>" aria-hidden="true"></i><span class="visually-hidden"><?= $nomeIc ?></span></label>
            <?php endforeach; ?>
        </div>
    </div>
</div>
