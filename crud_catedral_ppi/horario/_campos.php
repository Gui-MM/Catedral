<?php
// Campos do horário de missa. Espera: $horario (HorarioMissa ou null), $enderecos
$v = function ($campo, $getter, $padrao = '') use ($horario) {
    return old($campo, $horario ? $horario->$getter() : $padrao);
};
$diaAtual = (string) $v('dia_Semana', 'getDiaSemana', '0');
?>
<div class="row g-3">
    <div class="col-sm-6">
        <label for="dia_Semana" class="form-label">Dia da semana <span class="obrigatorio" aria-hidden="true">*</span></label>
        <select name="dia_Semana" id="dia_Semana" class="form-select" required>
            <?php foreach (diasSemana() as $n => $dia): ?>
                <option value="<?= $n ?>" <?= $diaAtual === (string) $n ? 'selected' : '' ?>><?= $dia ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-sm-6">
        <label for="hora" class="form-label">Horário <span class="obrigatorio" aria-hidden="true">*</span></label>
        <input type="time" name="hora" id="hora" class="form-control" required value="<?= e(substr((string) $v('hora', 'getHora'), 0, 5)) ?>">
        <div class="invalid-feedback">Informe o horário.</div>
    </div>
    <div class="col-12">
        <label for="descricao" class="form-label">Observação</label>
        <input type="text" name="descricao" id="descricao" class="form-control" maxlength="100"
               value="<?= e($v('descricao', 'getDescricao')) ?>" placeholder="Ex.: Missa das famílias; Seguida de Adoração">
    </div>
    <div class="col-12">
        <label for="id_Endereco" class="form-label">Local</label>
        <select name="id_Endereco" id="id_Endereco" class="form-select">
            <?php $endAtual = (string) $v('id_Endereco', 'getIdEndereco', '1');
            foreach ($enderecos as $end): ?>
                <option value="<?= (int) $end->id_Endereco ?>" <?= $endAtual === (string) $end->id_Endereco ? 'selected' : '' ?>><?= e(enderecoLinha($end)) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
</div>
