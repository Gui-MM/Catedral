<?php
// ==========================================================
// CAMPOS DO FORMULÁRIO DE ENDEREÇO
// Espera: $endereco (objeto Endereco ou null)
// ==========================================================
$v = function ($campo, $getter, $padrao = '') use ($endereco) {
    return old($campo, $endereco ? $endereco->$getter() : $padrao);
};
$ufAtual = $v('UF', 'getUF', 'RS');
?>

<div class="row g-3">
    <div class="col-md-4">
        <label for="CEP" class="form-label">CEP</label>
        <div class="input-group">
            <input name="CEP" id="CEP" type="text" inputmode="numeric" maxlength="9" class="form-control"
                   data-mascara="cep" placeholder="00000-000" value="<?= e($v('CEP', 'getCEP')) ?>" aria-describedby="ajudaCep">
            <button class="btn btn-suave" type="button" id="btnBuscarCep">
                <i class="bi bi-search" aria-hidden="true"></i> Buscar
            </button>
        </div>
        <div class="form-text" id="ajudaCep" aria-live="polite">Digite o CEP para preencher rua, bairro e cidade.</div>
    </div>

    <div class="col-md-8">
        <label for="rua" class="form-label">Rua / Logradouro <span class="obrigatorio" aria-hidden="true">*</span></label>
        <input name="rua" id="rua" type="text" maxlength="100" class="form-control" required autocomplete="address-line1"
               value="<?= e($v('rua', 'getRua')) ?>">
        <div class="invalid-feedback">Informe a rua.</div>
    </div>

    <div class="col-md-3">
        <label for="numero" class="form-label">Número</label>
        <input name="numero" id="numero" type="text" maxlength="10" class="form-control" placeholder="s/n"
               value="<?= e($v('numero', 'getNumero')) ?>">
    </div>

    <div class="col-md-4">
        <label for="bairro" class="form-label">Bairro</label>
        <input name="bairro" id="bairro" type="text" maxlength="60" class="form-control" value="<?= e($v('bairro', 'getBairro')) ?>">
    </div>

    <div class="col-md-3">
        <label for="cidade" class="form-label">Cidade <span class="obrigatorio" aria-hidden="true">*</span></label>
        <input name="cidade" id="cidade" type="text" maxlength="60" class="form-control" required
               value="<?= e($v('cidade', 'getCidade', 'Santo Ângelo')) ?>">
        <div class="invalid-feedback">Informe a cidade.</div>
    </div>

    <div class="col-md-2">
        <label for="UF" class="form-label">UF <span class="obrigatorio" aria-hidden="true">*</span></label>
        <select name="UF" id="UF" class="form-select" required>
            <?php foreach (listaUF() as $uf): ?>
                <option value="<?= $uf ?>" <?= $ufAtual === $uf ? 'selected' : '' ?>><?= $uf ?></option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<script>
// Busca o endereço pelo CEP no serviço público ViaCEP
document.addEventListener('DOMContentLoaded', function () {
    var campoCep = document.getElementById('CEP');
    var ajuda = document.getElementById('ajudaCep');
    var btn = document.getElementById('btnBuscarCep');

    function buscar() {
        var cep = campoCep.value.replace(/\D/g, '');
        if (cep.length !== 8) { ajuda.textContent = 'O CEP precisa ter 8 números.'; return; }
        ajuda.textContent = 'Buscando…';
        fetch('https://viacep.com.br/ws/' + cep + '/json/')
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (d.erro) { ajuda.textContent = 'CEP não encontrado. Preencha manualmente.'; return; }
                if (d.logradouro) document.getElementById('rua').value = d.logradouro;
                if (d.bairro) document.getElementById('bairro').value = d.bairro;
                document.getElementById('cidade').value = d.localidade;
                document.getElementById('UF').value = d.uf;
                ajuda.textContent = '✓ Endereço encontrado. Confira e informe o número.';
                document.getElementById(d.logradouro ? 'numero' : 'rua').focus();
            })
            .catch(function () { ajuda.textContent = 'Sem conexão com o serviço de CEP. Preencha manualmente.'; });
    }
    btn.addEventListener('click', buscar);
    campoCep.addEventListener('blur', function () {
        if (campoCep.value.replace(/\D/g, '').length === 8 && !document.getElementById('rua').value) buscar();
    });
});
</script>
