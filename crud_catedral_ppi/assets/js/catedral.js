// ==========================================================
// CATEDRAL – COMPORTAMENTOS DA INTERFACE
// ==========================================================
(function () {
    'use strict';

    var html = document.documentElement;
    var sistemaEscuro = window.matchMedia('(prefers-color-scheme: dark)');

    // ------------------------------------------------------
    // 1. TEMA (claro / noturno / automático)
    // ------------------------------------------------------
    function aplicarTema(tema) {
        localStorage.setItem('cat-tema', tema);
        var escuro = tema === 'escuro' || (tema === 'auto' && sistemaEscuro.matches);
        html.setAttribute('data-bs-theme', escuro ? 'dark' : 'light');
        html.setAttribute('data-tema-escolhido', tema);
        var radio = document.querySelector('input[name="tema"][value="' + tema + '"]');
        if (radio) radio.checked = true;
    }

    function alternarTema() {
        aplicarTema(html.getAttribute('data-bs-theme') === 'dark' ? 'claro' : 'escuro');
    }

    // se estiver em "auto", acompanha a mudança do sistema operacional
    sistemaEscuro.addEventListener('change', function () {
        if ((localStorage.getItem('cat-tema') || 'auto') === 'auto') aplicarTema('auto');
    });

    var btnTema = document.getElementById('btnTema');
    if (btnTema) btnTema.addEventListener('click', alternarTema);

    document.querySelectorAll('input[name="tema"]').forEach(function (r) {
        r.addEventListener('change', function () { aplicarTema(this.value); });
    });

    // ------------------------------------------------------
    // 2. MODO DALTÔNICO, ALTO CONTRASTE E TAMANHO DO TEXTO
    // ------------------------------------------------------
    function ligarChave(id, atributo, chave, valorLigado, valorDesligado) {
        var el = document.getElementById(id);
        if (!el) return;
        el.checked = html.getAttribute(atributo) === valorLigado;
        el.addEventListener('change', function () {
            var v = this.checked ? valorLigado : valorDesligado;
            html.setAttribute(atributo, v);
            localStorage.setItem(chave, v);
        });
    }
    ligarChave('chkDaltonico', 'data-daltonico', 'cat-daltonico', 'sim', 'nao');
    ligarChave('chkContraste', 'data-contraste', 'cat-contraste', 'alto', 'normal');

    document.querySelectorAll('input[name="fonte"]').forEach(function (r) {
        r.checked = r.value === (html.getAttribute('data-fonte') || 'normal');
        r.addEventListener('change', function () {
            html.setAttribute('data-fonte', this.value);
            localStorage.setItem('cat-fonte', this.value);
        });
    });

    var temaAtual = document.querySelector('input[name="tema"][value="' + (localStorage.getItem('cat-tema') || 'auto') + '"]');
    if (temaAtual) temaAtual.checked = true;

    // Atalho de teclado: Alt + T alterna o tema
    document.addEventListener('keydown', function (ev) {
        if (ev.altKey && (ev.key === 't' || ev.key === 'T')) {
            ev.preventDefault();
            alternarTema();
        }
    });

    // ------------------------------------------------------
    // 3. MENSAGENS (toasts) aparecem sozinhas
    // ------------------------------------------------------
    document.querySelectorAll('.toast').forEach(function (t) {
        bootstrap.Toast.getOrCreateInstance(t).show();
    });

    // ------------------------------------------------------
    // 4. CONFIRMAÇÃO DE EXCLUSÃO
    //    Botão: <button data-excluir="excluir.php" data-id="5" data-nome="...">
    // ------------------------------------------------------
    var modalEl = document.getElementById('modalExcluir');
    if (modalEl) {
        var modal = new bootstrap.Modal(modalEl);
        document.addEventListener('click', function (ev) {
            var btn = ev.target.closest('[data-excluir]');
            if (!btn) return;
            ev.preventDefault();
            document.getElementById('formExcluir').action = btn.getAttribute('data-excluir');
            document.getElementById('modalExcluirId').value = btn.getAttribute('data-id');
            document.getElementById('modalExcluirNome').textContent = btn.getAttribute('data-nome');
            modal.show();
        });
    }

    // ------------------------------------------------------
    // 5. BUSCA INSTANTÂNEA NAS TABELAS
    //    <input data-busca="#idDaTabela">
    // ------------------------------------------------------
    function semAcento(txt) {
        return txt.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase();
    }

    document.querySelectorAll('[data-busca]').forEach(function (campo) {
        var tabela = document.querySelector(campo.getAttribute('data-busca'));
        if (!tabela) return;
        var linhas = tabela.querySelectorAll('tbody tr[data-linha]');
        var contador = document.querySelector(campo.getAttribute('data-contador'));
        var semResultado = tabela.querySelector('.sem-resultado');

        function filtrar() {
            var termo = semAcento(campo.value.trim());
            var visiveis = 0;
            linhas.forEach(function (tr) {
                var mostra = semAcento(tr.textContent).indexOf(termo) !== -1;
                tr.hidden = !mostra;
                if (mostra) visiveis++;
            });
            if (contador) contador.textContent = visiveis + ' de ' + linhas.length;
            if (semResultado) semResultado.hidden = visiveis !== 0;
        }
        campo.addEventListener('input', filtrar);

        // tecla "/" leva para a busca (como em muitos sites)
        document.addEventListener('keydown', function (ev) {
            if (ev.key === '/' && !/input|textarea|select/i.test(document.activeElement.tagName)) {
                ev.preventDefault();
                campo.focus();
            }
        });
    });

    // ------------------------------------------------------
    // 6. MÁSCARAS SIMPLES (CPF e CEP)
    // ------------------------------------------------------
    function mascara(seletor, formatar) {
        document.querySelectorAll(seletor).forEach(function (el) {
            el.addEventListener('input', function () { this.value = formatar(this.value.replace(/\D/g, '')); });
            el.value = formatar(el.value.replace(/\D/g, ''));
        });
    }
    mascara('[data-mascara="cpf"]', function (v) {
        v = v.slice(0, 11);
        return v.replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d{1,2})$/, '$1-$2');
    });
    mascara('[data-mascara="cep"]', function (v) {
        v = v.slice(0, 8);
        return v.replace(/(\d{5})(\d)/, '$1-$2');
    });

    // ------------------------------------------------------
    // 7. VALIDAÇÃO DOS FORMULÁRIOS (mensagens do Bootstrap)
    // ------------------------------------------------------
    document.querySelectorAll('form.validar').forEach(function (form) {
        form.addEventListener('submit', function (ev) {
            if (!form.checkValidity()) {
                ev.preventDefault();
                ev.stopPropagation();
                var primeiro = form.querySelector(':invalid');
                if (primeiro) primeiro.focus();
            } else {
                // evita clique duplo (cadastro em dobro)
                var btn = form.querySelector('[type="submit"]');
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Salvando...';
                }
            }
            form.classList.add('was-validated');
        });
    });

    // contador de caracteres: <input maxlength="150" data-contar="#idDoContador">
    document.querySelectorAll('[data-contar]').forEach(function (el) {
        var saida = document.querySelector(el.getAttribute('data-contar'));
        function atualizar() { saida.textContent = el.value.length + '/' + el.maxLength; }
        el.addEventListener('input', atualizar);
        atualizar();
    });

    // mostrar/ocultar senha
    document.querySelectorAll('[data-ver-senha]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var campo = document.querySelector(this.getAttribute('data-ver-senha'));
            var mostrar = campo.type === 'password';
            campo.type = mostrar ? 'text' : 'password';
            this.setAttribute('aria-label', mostrar ? 'Ocultar senha' : 'Mostrar senha');
            this.querySelector('i').className = 'bi ' + (mostrar ? 'bi-eye-slash' : 'bi-eye');
        });
    });
})();
