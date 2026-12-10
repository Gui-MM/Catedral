<?php
// ==========================================================
// CAMPOS DO FORMULÁRIO DE EVENTO
// Usado por formulario.php e editar.php.
// Espera: $evento (objeto Evento ou null) e $enderecos
// ==========================================================
$v = function ($campo, $getter, $padrao = '') use ($evento) {
    return old($campo, $evento ? $evento->$getter() : $padrao);
};
$tipoAtual = $v('tipo_Evento', 'getTipoEvento', 'Missa');
$horaAtual = substr((string) $v('hora_evento', 'getHoraEvento'), 0, 5);
$endAtual  = $v('id_Endereco', 'getIdEndereco', 1);
?>

<h2 class="secao-form">O quê</h2>
<div class="row g-3">
    <div class="col-md-4">
        <label for="tipo_Evento" class="form-label">Tipo <span class="obrigatorio" aria-hidden="true">*</span></label>
        <select name="tipo_Evento" id="tipo_Evento" class="form-select" required aria-describedby="ajudaTipo">
            <?php foreach (array_keys(tiposEvento()) as $tipo): ?>
                <option value="<?= e($tipo) ?>" <?= $tipoAtual === $tipo ? 'selected' : '' ?>><?= e($tipo) ?></option>
            <?php endforeach; ?>
        </select>
        <div class="form-text" id="ajudaTipo">Só eventos do tipo <strong>Missa</strong> recebem intenções.</div>
    </div>

    <div class="col-md-8">
        <label for="nome_Evento" class="form-label">Nome do evento <span class="obrigatorio" aria-hidden="true">*</span></label>
        <input name="nome_Evento" id="nome_Evento" type="text" maxlength="100" class="form-control" required
               value="<?= e($v('nome_Evento', 'getNomeEvento')) ?>" placeholder="Ex.: Missa da Noite de Natal" list="sugestoesEvento" autocomplete="off">
        <datalist id="sugestoesEvento">
            <option value="Missa Dominical">
            <option value="Missa pelos Enfermos">
            <option value="Batizado Comunitário">
            <option value="Encontro de Preparação para Noivos">
            <option value="Encontro de Pais e Padrinhos para o Batismo">
            <option value="Adoração ao Santíssimo">
            <option value="Primeira Eucaristia">
            <option value="Crisma">
        </datalist>
        <div class="invalid-feedback">Informe o nome do evento.</div>
    </div>

    <div class="col-12">
        <label for="descricao" class="form-label">Descrição</label>
        <textarea name="descricao" id="descricao" class="form-control" rows="3" maxlength="1000"
                  placeholder="Informações para os fiéis: tempo litúrgico, o que levar, inscrições…"><?= e($v('descricao', 'getDescricao')) ?></textarea>
        <div class="form-text">Aparece na agenda do site público.</div>
    </div>
</div>

<h2 class="secao-form">Quando e onde</h2>
<div class="row g-3">
    <div class="col-sm-6 col-md-3">
        <label for="data_evento" class="form-label">Data <span class="obrigatorio" aria-hidden="true">*</span></label>
        <input name="data_evento" id="data_evento" type="date" class="form-control" required value="<?= e($v('data_evento', 'getDataEvento')) ?>">
        <div class="invalid-feedback">Informe a data.</div>
    </div>

    <div class="col-sm-6 col-md-3">
        <label for="hora_evento" class="form-label">Horário <span class="obrigatorio" aria-hidden="true">*</span></label>
        <input name="hora_evento" id="hora_evento" type="time" class="form-control" required value="<?= e($horaAtual) ?>">
        <div class="invalid-feedback">Informe o horário.</div>
    </div>

    <div class="col-md-6">
        <label for="id_Endereco" class="form-label">Local <span class="obrigatorio" aria-hidden="true">*</span></label>
        <select name="id_Endereco" id="id_Endereco" class="form-select" required>
            <option value="">Selecione o local…</option>
            <?php foreach ($enderecos as $end): ?>
                <option value="<?= (int) $end->id_Endereco ?>" <?= (string) $endAtual === (string) $end->id_Endereco ? 'selected' : '' ?>>
                    <?= e(enderecoLinha($end)) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <div class="invalid-feedback">Escolha onde o evento acontecerá.</div>
        <div class="form-text">Local não está na lista? <a href="../endereco/formulario.php">Cadastre um novo endereço</a>.</div>
    </div>
</div>
