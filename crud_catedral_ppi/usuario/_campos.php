<?php
// ==========================================================
// CAMPOS DO FORMULÁRIO DE USUÁRIO
// Usado por formulario.php e editar.php.
// Espera: $usuario (objeto Usuario ou null), $enderecos, $eclesiasticos
// ==========================================================
$editando = $usuario !== null;
$v = function ($campo, $getter) use ($usuario) {
    return old($campo, $usuario ? $usuario->$getter() : '');
};
$estadoAtual = $v('estado_Civil', 'getEstadoCivil');
$sexoAtual   = $v('sexo', 'getSexo');
$tipoAtual   = $v('tipo_Usuario', 'getTipoUsuario') ?: 'N';
?>

<h2 class="secao-form">Dados pessoais</h2>
<div class="row g-3">
    <div class="col-md-8">
        <label for="nome" class="form-label">Nome completo <span class="obrigatorio" aria-hidden="true">*</span></label>
        <input name="nome" id="nome" type="text" maxlength="100" class="form-control" required autocomplete="name"
               value="<?= e($v('nome', 'getNome')) ?>">
        <div class="invalid-feedback">Informe o nome.</div>
    </div>

    <div class="col-md-4">
        <label for="data_Nascimento" class="form-label">Nascimento</label>
        <input name="data_Nascimento" id="data_Nascimento" type="date" class="form-control" max="<?= date('Y-m-d') ?>"
               value="<?= e($v('data_Nascimento', 'getDataNascimento')) ?>" autocomplete="bday">
    </div>

    <div class="col-md-4">
        <label for="CPF" class="form-label">CPF <span class="obrigatorio" aria-hidden="true">*</span></label>
        <input name="CPF" id="CPF" type="text" inputmode="numeric" maxlength="14" class="form-control" required
               data-mascara="cpf" placeholder="000.000.000-00" pattern="\d{3}\.?\d{3}\.?\d{3}-?\d{2}"
               value="<?= e($v('CPF', 'getCPF')) ?>">
        <div class="invalid-feedback">Informe um CPF com 11 dígitos.</div>
    </div>

    <div class="col-md-4">
        <label for="sexo" class="form-label">Sexo <span class="obrigatorio" aria-hidden="true">*</span></label>
        <select name="sexo" id="sexo" class="form-select" required>
            <option value="">Selecione…</option>
            <option value="F" <?= $sexoAtual === 'F' ? 'selected' : '' ?>>Feminino</option>
            <option value="M" <?= $sexoAtual === 'M' ? 'selected' : '' ?>>Masculino</option>
        </select>
        <div class="invalid-feedback">Selecione uma opção.</div>
    </div>

    <div class="col-md-4">
        <label for="estado_Civil" class="form-label">Estado civil <span class="obrigatorio" aria-hidden="true">*</span></label>
        <select name="estado_Civil" id="estado_Civil" class="form-select" required>
            <option value="">Selecione…</option>
            <?php foreach (opcoesEstadoCivil() as $op): ?>
                <option value="<?= e($op) ?>" <?= $estadoAtual === $op ? 'selected' : '' ?>><?= e($op) ?></option>
            <?php endforeach; ?>
        </select>
        <div class="invalid-feedback">Selecione o estado civil.</div>
    </div>
</div>

<h2 class="secao-form">Contato e endereço</h2>
<div class="row g-3">
    <div class="col-md-6">
        <label for="email" class="form-label">E-mail <span class="obrigatorio" aria-hidden="true">*</span></label>
        <input name="email" id="email" type="email" maxlength="100" class="form-control" required autocomplete="email"
               value="<?= e($v('email', 'getEmail')) ?>" placeholder="nome@exemplo.com">
        <div class="invalid-feedback">Informe um e-mail válido.</div>
    </div>

    <div class="col-md-6">
        <label for="telefone" class="form-label">Telefone / WhatsApp</label>
        <input name="telefone" id="telefone" type="tel" maxlength="20" class="form-control" autocomplete="tel"
               value="<?= e($v('telefone', 'getTelefone')) ?>" placeholder="(55) 99999-0000">
    </div>

    <div class="col-12">
        <label for="id_Endereco" class="form-label">Endereço</label>
        <select name="id_Endereco" id="id_Endereco" class="form-select">
            <option value="">Não informado</option>
            <?php $endAtual = $v('id_Endereco', 'getIdEndereco');
            foreach ($enderecos as $end): ?>
                <option value="<?= (int) $end->id_Endereco ?>" <?= (string) $endAtual === (string) $end->id_Endereco ? 'selected' : '' ?>>
                    <?= e(enderecoLinha($end)) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <div class="form-text"><a href="../endereco/formulario.php">Cadastrar novo endereço</a></div>
    </div>
</div>

<h2 class="secao-form">Comunidade</h2>
<div class="row g-3">
    <div class="col-md-6">
        <div class="form-check form-switch">
            <?php $diz = !empty($_SESSION['old']) ? !empty($_SESSION['old']['dizimista']) : ($usuario ? $usuario->getDizimista() : 0); ?>
            <input class="form-check-input" type="checkbox" role="switch" name="dizimista" id="dizimista" value="1" <?= $diz ? 'checked' : '' ?>>
            <label class="form-check-label" for="dizimista">
                <i class="bi bi-coin" aria-hidden="true"></i> É dizimista
                <small class="d-block text-body-secondary">Aparece no controle do dízimo.</small>
            </label>
        </div>
    </div>
    <div class="col-md-6 small texto-secundario">
        <i class="bi bi-journal-bookmark" aria-hidden="true"></i>
        Os sacramentos (batismo, crisma…) são vinculados no <a href="../eclesiastico/listar.php">Livro de Sacramentos</a>.
    </div>
</div>

<h2 class="secao-form">Privacidade (LGPD)</h2>
<?php $lgpd = !empty($_SESSION['old']) ? !empty($_SESSION['old']['consentimento_LGPD']) : ($usuario ? $usuario->getConsentimentoLGPD() : 0); ?>
<div class="form-check consentimento">
    <input class="form-check-input" type="checkbox" name="consentimento_LGPD" id="consentimento_LGPD" value="1" <?= $lgpd ? 'checked' : '' ?>>
    <label class="form-check-label" for="consentimento_LGPD">
        O fiel <strong>autorizou</strong> o tratamento dos seus dados pessoais e religiosos pela paróquia, conforme a
        <a href="../privacidade.php" target="_blank">política de privacidade</a> (termo v<?= VERSAO_TERMO_LGPD ?>).
        <small class="d-block text-body-secondary">Qualquer mudança nesta opção fica registrada com data e hora.</small>
    </label>
</div>

<h2 class="secao-form">Acesso ao sistema</h2>
<div class="row g-3">
    <div class="col-md-6">
        <span class="form-label d-block">Perfil <span class="obrigatorio" aria-hidden="true">*</span></span>
        <div class="btn-group w-100" role="group" aria-label="Perfil de acesso">
            <input type="radio" class="btn-check" name="tipo_Usuario" id="tipoN" value="N" <?= $tipoAtual === 'N' ? 'checked' : '' ?>>
            <label class="btn btn-outline-secondary" for="tipoN"><i class="bi bi-person" aria-hidden="true"></i> Fiel</label>
            <input type="radio" class="btn-check" name="tipo_Usuario" id="tipoA" value="A" <?= $tipoAtual === 'A' ? 'checked' : '' ?>>
            <label class="btn btn-outline-secondary" for="tipoA"><i class="bi bi-shield-check" aria-hidden="true"></i> Administrador</label>
        </div>
        <div class="form-text">Administradores poderão gerenciar todos os cadastros.</div>
    </div>

    <div class="col-md-6">
        <label for="senha" class="form-label">Senha <?= $editando ? '' : '<span class="obrigatorio" aria-hidden="true">*</span>' ?></label>
        <div class="input-group">
            <input name="senha" id="senha" type="password" minlength="6" maxlength="60" class="form-control"
                   autocomplete="new-password" <?= $editando ? 'placeholder="Deixe em branco para manter a atual"' : 'required' ?>
                   aria-describedby="ajudaSenha">
            <button class="btn btn-suave" type="button" data-ver-senha="#senha" aria-label="Mostrar senha">
                <i class="bi bi-eye" aria-hidden="true"></i>
            </button>
            <div class="invalid-feedback">A senha precisa ter pelo menos 6 caracteres.</div>
        </div>
        <div class="form-text" id="ajudaSenha">Mínimo de 6 caracteres. A senha é guardada criptografada.</div>
    </div>
</div>
