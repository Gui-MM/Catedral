<?php
// ==========================================================
// CAMPOS DO FORMULÁRIO DE INTENÇÃO
// Usado por formulario.php (novo) e editar.php (alterar).
// Espera: $intencao (objeto Intencao ou null), $usuarios, $missas
// ==========================================================
$v = function ($campo, $getter, $padrao = '') use ($intencao) {
    return old($campo, $intencao ? $intencao->$getter() : $padrao);
};
$tipoAtual    = $v('tipo_Intencao', 'getTipoIntencao');
$usuarioAtual = $v('id_Usuario', 'getIdUsuario');
$missaAtual   = $v('id_Evento', 'getIdEvento', $_GET['id_Evento'] ?? '');
$statusAtual  = $v('status', 'getStatus', 'A');
?>

<h2 class="secao-form">1. Tipo de intenção</h2>
<fieldset class="mb-2">
    <legend class="visually-hidden">Tipo de intenção</legend>
    <div class="opcoes-tipo">
        <?php foreach (tiposIntencao() as $letra => $t): ?>
            <div class="<?= $t['classe'] ?>">
                <input type="radio" class="btn-check" name="tipo_Intencao" id="tipo<?= $letra ?>" value="<?= $letra ?>"
                       <?= $tipoAtual === $letra ? 'checked' : '' ?> required>
                <label for="tipo<?= $letra ?>"><i class="bi <?= $t['icone'] ?>" aria-hidden="true"></i> <?= e($t['nome']) ?></label>
            </div>
        <?php endforeach; ?>
    </div>
</fieldset>

<h2 class="secao-form">2. Intenção e missa</h2>
<div class="row g-3">
    <div class="col-12">
        <label for="nome_Descricao" class="form-label">Intenção <span class="obrigatorio" aria-hidden="true">*</span></label>
        <textarea name="nome_Descricao" id="nome_Descricao" class="form-control" rows="3" maxlength="150" required
                  placeholder="Ex.: Pela saúde de Dona Maria; Pela alma de João Silva…"
                  aria-describedby="ajudaDescricao contadorDescricao" data-contar="#contadorDescricao"><?= e($v('nome_Descricao', 'getNomeDescricao')) ?></textarea>
        <div class="d-flex justify-content-between form-text">
            <span id="ajudaDescricao">Escreva como deve ser lida durante a celebração.</span>
            <span id="contadorDescricao" aria-live="polite"></span>
        </div>
        <div class="invalid-feedback">Descreva a intenção.</div>
    </div>

    <div class="col-md-8">
        <label for="id_Evento" class="form-label">Missa em que será lida</label>
        <select name="id_Evento" id="id_Evento" class="form-select">
            <option value="">A definir</option>
            <?php foreach ($missas as $m): ?>
                <option value="<?= (int) $m->id_Evento ?>" <?= (string) $missaAtual === (string) $m->id_Evento ? 'selected' : '' ?>>
                    <?= e(rotuloMissa($m)) ?><?= $m->data_evento < date('Y-m-d') ? ' (já realizada)' : '' ?>
                </option>
            <?php endforeach; ?>
        </select>
        <div class="form-text">Só aparecem eventos do tipo Missa. <a href="../evento/formulario.php">Agendar missa</a>.</div>
    </div>

    <div class="col-md-4">
        <label for="status" class="form-label">Situação</label>
        <select name="status" id="status" class="form-select">
            <?php foreach (statusIntencao() as $letra => $s): ?>
                <option value="<?= $letra ?>" <?= $statusAtual === $letra ? 'selected' : '' ?>><?= $s['nome'] ?></option>
            <?php endforeach; ?>
        </select>
        <div class="form-text">Só intenções aprovadas vão para a lista da missa.</div>
    </div>
</div>

<h2 class="secao-form">3. Quem pediu</h2>
<div class="row g-3">
    <div class="col-md-6">
        <label for="id_Usuario" class="form-label">Fiel cadastrado</label>
        <select name="id_Usuario" id="id_Usuario" class="form-select" aria-describedby="ajudaFiel">
            <option value="">Não é cadastrado</option>
            <?php foreach ($usuarios as $u): ?>
                <option value="<?= (int) $u->id_Usuario ?>" <?= (string) $usuarioAtual === (string) $u->id_Usuario ? 'selected' : '' ?>>
                    <?= e($u->nome) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <div class="form-text" id="ajudaFiel">Ou preencha nome e contato ao lado.</div>
    </div>
    <div class="col-md-3">
        <label for="nome_Solicitante" class="form-label">Nome</label>
        <input type="text" name="nome_Solicitante" id="nome_Solicitante" class="form-control" maxlength="100"
               value="<?= e($v('nome_Solicitante', 'getNomeSolicitante')) ?>">
    </div>
    <div class="col-md-3">
        <label for="contato_Solicitante" class="form-label">Contato</label>
        <input type="text" name="contato_Solicitante" id="contato_Solicitante" class="form-control" maxlength="100"
               value="<?= e($v('contato_Solicitante', 'getContatoSolicitante')) ?>" placeholder="E-mail ou telefone">
    </div>
</div>
