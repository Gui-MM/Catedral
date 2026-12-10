<?php
// ==========================================================
// PEDIDO DE INTENÇÃO ONLINE (público ou fiel logado)
// O pedido entra como "Aguardando" e a secretaria aprova.
// ==========================================================
require 'includes/funcoes.php';
require 'includes/auth.php';
require 'conexao.php';
require 'classes/Intencao.php';

$logado = usuarioLogado();

// Missas futuras para escolher (opcional)
$missas = $conn->query("SELECT id_Evento, nome_Evento, data_evento, hora_evento FROM evento
                        WHERE tipo_Evento = 'Missa' AND data_evento >= CURDATE()
                        ORDER BY data_evento, hora_evento LIMIT 20")->fetchAll();

// ==========================================================
// PROCESSAR O ENVIO
// ==========================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf('pedir_intencao.php');

    // "pote de mel": campo invisível que só robôs preenchem
    if (!empty($_POST['site'])) {
        redirecionar('index.php');
    }

    // limite simples: no máximo 5 pedidos por hora nesta sessão
    $_SESSION['pedidos'] = array_filter($_SESSION['pedidos'] ?? [], fn($t) => $t > time() - 3600);
    if (count($_SESSION['pedidos']) >= 5) {
        voltarComErro('pedir_intencao.php', 'Você já enviou vários pedidos agora há pouco. Se precisar de mais, procure a secretaria.');
    }

    $nome    = trim($_POST['nome_Solicitante'] ?? '');
    $contato = trim($_POST['contato_Solicitante'] ?? '');

    if (!isset($_POST['tipo_Intencao'], tiposIntencao()[$_POST['tipo_Intencao']]) || trim($_POST['nome_Descricao'] ?? '') === '') {
        voltarComErro('pedir_intencao.php', 'Escolha o tipo e escreva a intenção.');
    }
    if (!$logado && ($nome === '' || $contato === '')) {
        voltarComErro('pedir_intencao.php', 'Informe seu nome e um contato (e-mail ou telefone).');
    }
    if (empty($_POST['consentimento'])) {
        voltarComErro('pedir_intencao.php', 'Para enviar o pedido é preciso concordar com o uso dos dados (LGPD).');
    }

    // a missa escolhida precisa ser uma missa futura válida
    $idMissa = (int) ($_POST['id_Evento'] ?? 0);
    if ($idMissa && !in_array($idMissa, array_map(fn($m) => (int) $m->id_Evento, $missas), true)) {
        $idMissa = 0;
    }

    $intencao = new Intencao();
    $intencao->setTipoIntencao($_POST['tipo_Intencao']);
    $intencao->setNomeDescricao(mb_substr($_POST['nome_Descricao'], 0, 150));
    $intencao->setIdEvento($idMissa ?: null);
    $intencao->setStatus('P');
    $intencao->setOrigem('O');
    if ($logado) {
        $intencao->setIdUsuario($logado['id']);
    } else {
        $intencao->setNomeSolicitante(mb_substr($nome, 0, 100));
        $intencao->setContatoSolicitante(mb_substr($contato, 0, 100));
    }

    try {
        $conn->beginTransaction();

        $stmt = $conn->prepare("INSERT INTO intencao
            (tipo_Intencao, id_Usuario, id_Evento, nome_Descricao, nome_Solicitante, contato_Solicitante, status, origem)
            VALUES (:tipo, :usuario, :evento, :descricao, :nome, :contato, :status, :origem)");
        $stmt->bindValue(':tipo', $intencao->getTipoIntencao());
        $stmt->bindValue(':usuario', $intencao->getIdUsuario(), $intencao->getIdUsuario() ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $stmt->bindValue(':evento', $intencao->getIdEvento(), $intencao->getIdEvento() ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $stmt->bindValue(':descricao', $intencao->getNomeDescricao());
        $stmt->bindValue(':nome', $intencao->getNomeSolicitante());
        $stmt->bindValue(':contato', $intencao->getContatoSolicitante());
        $stmt->bindValue(':status', $intencao->getStatus());
        $stmt->bindValue(':origem', $intencao->getOrigem());
        $stmt->execute();

        // LGPD: registra o consentimento dado neste pedido
        $emailContato = filter_var($contato, FILTER_VALIDATE_EMAIL) ? $contato : null;
        registrarConsentimento(
            $conn,
            $logado['id'] ?? null,
            $logado['nome'] ?? $nome,
            $logado['email'] ?? $emailContato,
            'Pedido de intenção',
            true
        );

        $conn->commit();
    } catch (PDOException $e) {
        $conn->rollBack();
        voltarComErro('pedir_intencao.php', 'Não foi possível enviar agora. Tente novamente em instantes.');
    }

    $_SESSION['pedidos'][] = time();
    flash('sucesso', 'Pedido recebido! A secretaria vai confirmar sua intenção. Que Deus abençoe.');
    redirecionar($logado ? 'minha_area.php' : 'pedir_intencao.php?enviado=1');
}

$titulo = 'Pedir intenção';
require 'includes/layout_topo.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-9">

        <?php if (isset($_GET['enviado'])): ?>
            <div class="cartao cartao-corpo text-center mb-4 confirmacao">
                <i class="bi bi-envelope-heart" aria-hidden="true"></i>
                <h1 class="h2">Pedido enviado!</h1>
                <p class="mb-3">Sua intenção foi recebida e será confirmada pela secretaria paroquial.<br>
                   "Tudo o que pedirdes com fé, na oração, vós o recebereis." (Mt 21,22)</p>
                <div class="d-flex flex-wrap gap-2 justify-content-center">
                    <a href="pedir_intencao.php" class="btn btn-principal"><i class="bi bi-plus-lg" aria-hidden="true"></i> Pedir outra intenção</a>
                    <a href="index.php" class="btn btn-suave"><i class="bi bi-house" aria-hidden="true"></i> Voltar ao início</a>
                </div>
            </div>
        <?php else: ?>

        <?php cabecalhoPagina('Pedir uma intenção', 'Sua intenção será lembrada durante a Santa Missa.', 'bi-chat-heart'); ?>

        <form method="post" class="cartao validar" novalidate>
            <?= campoCsrf() ?>
            <!-- campo invisível anti-robô -->
            <div class="d-none" aria-hidden="true"><label>Não preencha <input type="text" name="site" tabindex="-1" autocomplete="off"></label></div>

            <div class="cartao-corpo">
                <h2 class="secao-form">1. Tipo de intenção</h2>
                <fieldset>
                    <legend class="visually-hidden">Tipo de intenção</legend>
                    <div class="opcoes-tipo">
                        <?php foreach (tiposIntencao() as $letra => $t): ?>
                            <div class="<?= $t['classe'] ?>">
                                <input type="radio" class="btn-check" name="tipo_Intencao" id="tipo<?= $letra ?>" value="<?= $letra ?>"
                                       <?= old('tipo_Intencao') === $letra ? 'checked' : '' ?> required>
                                <label for="tipo<?= $letra ?>"><i class="bi <?= $t['icone'] ?>" aria-hidden="true"></i> <?= e($t['nome']) ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </fieldset>

                <div class="aviso-lgpd mt-3" id="avisoSaude" hidden>
                    <i class="bi bi-shield-lock" aria-hidden="true"></i>
                    <div><strong>Cuidado com dados de saúde.</strong> Eles são dados sensíveis (LGPD). Não é preciso dizer a doença:
                        escreva apenas "Pela saúde de Maria", por exemplo.</div>
                </div>

                <h2 class="secao-form">2. Sua intenção</h2>
                <div class="row g-3">
                    <div class="col-12">
                        <label for="nome_Descricao" class="form-label">Intenção <span class="obrigatorio" aria-hidden="true">*</span></label>
                        <textarea name="nome_Descricao" id="nome_Descricao" class="form-control" rows="3" maxlength="150" required
                                  placeholder="Ex.: Pela alma de João Silva; Em ação de graças pelo aniversário de Ana…"
                                  data-contar="#contador" aria-describedby="ajuda contador"><?= e(old('nome_Descricao')) ?></textarea>
                        <div class="d-flex justify-content-between form-text">
                            <span id="ajuda">Escreva do jeito que deve ser lida na missa.</span>
                            <span id="contador" aria-live="polite"></span>
                        </div>
                        <div class="invalid-feedback">Escreva a intenção.</div>
                    </div>

                    <div class="col-12">
                        <label for="id_Evento" class="form-label">Em qual missa?</label>
                        <select name="id_Evento" id="id_Evento" class="form-select">
                            <option value="">A próxima missa disponível (a secretaria escolhe)</option>
                            <?php foreach ($missas as $m): ?>
                                <option value="<?= (int) $m->id_Evento ?>" <?= (string) old('id_Evento', $_GET['id_Evento'] ?? '') === (string) $m->id_Evento ? 'selected' : '' ?>>
                                    <?= e(rotuloMissa($m)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <h2 class="secao-form">3. Seus dados</h2>
                <?php if ($logado): ?>
                    <p class="mb-0"><i class="bi bi-person-check" aria-hidden="true"></i> Pedido em nome de <strong><?= e($logado['nome']) ?></strong>.
                        Você poderá acompanhar em <a href="minha_area.php">Minha área</a>.</p>
                <?php else: ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nome_Solicitante" class="form-label">Seu nome <span class="obrigatorio" aria-hidden="true">*</span></label>
                            <input type="text" name="nome_Solicitante" id="nome_Solicitante" class="form-control" maxlength="100" required
                                   autocomplete="name" value="<?= e(old('nome_Solicitante')) ?>">
                            <div class="invalid-feedback">Informe seu nome.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="contato_Solicitante" class="form-label">E-mail ou telefone <span class="obrigatorio" aria-hidden="true">*</span></label>
                            <input type="text" name="contato_Solicitante" id="contato_Solicitante" class="form-control" maxlength="100" required
                                   value="<?= e(old('contato_Solicitante')) ?>" aria-describedby="ajudaContato">
                            <div class="form-text" id="ajudaContato">Só para a secretaria confirmar o pedido, se necessário.</div>
                            <div class="invalid-feedback">Informe um contato.</div>
                        </div>
                    </div>
                    <p class="small mt-2 mb-0">Já é cadastrado? <a href="login.php">Entre</a> para acompanhar seus pedidos.</p>
                <?php endif; ?>

                <h2 class="secao-form">4. Privacidade</h2>
                <div class="form-check consentimento">
                    <input class="form-check-input" type="checkbox" name="consentimento" id="consentimento" value="1" required>
                    <label class="form-check-label" for="consentimento">
                        Autorizo a <?= e(NOME_PAROQUIA) ?> a usar os dados deste pedido para registrar a intenção e
                        <strong>lê-la publicamente durante a missa</strong>, inclusive nomes e, se houver, informações de saúde.
                        Meu contato será usado apenas para confirmar o pedido.
                        <a href="privacidade.php" target="_blank">Leia a política de privacidade</a>.
                    </label>
                    <div class="invalid-feedback">É preciso autorizar para enviar o pedido.</div>
                </div>
            </div>

            <div class="rodape-form">
                <a href="index.php" class="btn btn-suave"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar</a>
                <button type="submit" class="btn btn-principal"><i class="bi bi-send-heart" aria-hidden="true"></i> Enviar pedido</button>
            </div>
        </form>

        <script>
            // mostra o aviso de dados sensíveis quando o tipo é "Saúde"
            document.querySelectorAll('input[name="tipo_Intencao"]').forEach(function (r) {
                r.addEventListener('change', function () {
                    document.getElementById('avisoSaude').hidden = this.value !== 'C';
                });
                if (r.checked && r.value === 'C') document.getElementById('avisoSaude').hidden = false;
            });
        </script>
        <?php endif; ?>
    </div>
</div>

<?php require 'includes/layout_rodape.php'; ?>
