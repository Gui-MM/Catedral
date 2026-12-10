<?php
// ==========================================================
// MINHA ÁREA – página do fiel logado (qualquer perfil)
// ==========================================================
require 'includes/funcoes.php';
require 'includes/auth.php';
require 'conexao.php';

exigirLogin();
$eu = usuarioLogado();
$id = $eu['id'];

// ==========================================================
// AÇÕES (POST): trocar senha, consentimento, pedir exclusão
// ==========================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf('minha_area.php');
    $acao = $_POST['acao'] ?? '';

    if ($acao === 'senha') {
        $atual = $_POST['senha_atual'] ?? '';
        $nova  = $_POST['senha_nova'] ?? '';
        $hash  = $conn->query("SELECT senha FROM usuario WHERE id_Usuario = " . (int) $id)->fetchColumn();

        if (!password_verify($atual, $hash)) {
            flash('erro', 'A senha atual não confere.');
        } elseif (mb_strlen($nova) < 6) {
            flash('erro', 'A nova senha precisa ter pelo menos 6 caracteres.');
        } elseif ($nova !== ($_POST['senha_confirma'] ?? '')) {
            flash('erro', 'A confirmação não é igual à nova senha.');
        } else {
            $stm = $conn->prepare("UPDATE usuario SET senha = :s WHERE id_Usuario = :id");
            $stm->execute([':s' => password_hash($nova, PASSWORD_DEFAULT), ':id' => $id]);
            flash('sucesso', 'Senha alterada.');
        }
    }

    if ($acao === 'consentimento') {
        $aceito = ($_POST['valor'] ?? '') === '1';
        $stm = $conn->prepare("UPDATE usuario SET consentimento_LGPD = :c, data_Consentimento = NOW() WHERE id_Usuario = :id");
        $stm->execute([':c' => $aceito ? 1 : 0, ':id' => $id]);
        registrarConsentimento($conn, $id, $eu['nome'], $eu['email'], 'Cadastro de fiel', $aceito);
        flash($aceito ? 'sucesso' : 'aviso', $aceito
            ? 'Obrigado! Seu consentimento foi registrado.'
            : 'Consentimento revogado. A secretaria manterá apenas os dados exigidos por lei e os registros sacramentais.');
    }

    if ($acao === 'exclusao') {
        registrarConsentimento($conn, $id, $eu['nome'], $eu['email'], 'Solicitação de exclusão de dados', false);
        flash('aviso', 'Pedido de exclusão registrado. A secretaria entrará em contato para concluir.');
    }

    redirecionar('minha_area.php');
}

// ==========================================================
// DADOS
// ==========================================================
$stm = $conn->prepare("SELECT u.*, en.rua, en.numero, en.bairro, en.cidade, en.UF
                       FROM usuario u LEFT JOIN endereco en ON u.id_Endereco = en.id_Endereco
                       WHERE u.id_Usuario = :id");
$stm->execute([':id' => $id]);
$dados = $stm->fetch();

$stm = $conn->prepare("SELECT i.*, ev.nome_Evento, ev.data_evento, ev.hora_evento
                       FROM intencao i LEFT JOIN evento ev ON i.id_Evento = ev.id_Evento
                       WHERE i.id_Usuario = :id ORDER BY i.data_Pedido DESC LIMIT 20");
$stm->execute([':id' => $id]);
$intencoes = $stm->fetchAll();

$stm = $conn->prepare("SELECT * FROM eclesiastico WHERE id_Usuario = :id ORDER BY data_Sacramento");
$stm->execute([':id' => $id]);
$sacramentos = $stm->fetchAll();

$stm = $conn->prepare("SELECT p.nome, p.icone, p.encontros, m.funcao FROM pastoral_membro m
                       JOIN pastoral p ON p.id_Pastoral = m.id_Pastoral WHERE m.id_Usuario = :id ORDER BY p.nome");
$stm->execute([':id' => $id]);
$pastorais = $stm->fetchAll();

$ano = (int) date('Y');
$stm = $conn->prepare("SELECT MONTH(competencia) AS mes, valor FROM dizimo WHERE id_Usuario = :id AND YEAR(competencia) = :ano");
$stm->execute([':id' => $id, ':ano' => $ano]);
$dizimoMeses = $stm->fetchAll(PDO::FETCH_KEY_PAIR);

$titulo = 'Minha área';
require 'includes/layout_topo.php';
cabecalhoPagina(
    'Olá, ' . explode(' ', $dados->nome)[0] . '!',
    'Seus dados, intenções e vida na comunidade.',
    'bi-person-circle',
    '<a class="btn btn-principal" href="pedir_intencao.php"><i class="bi bi-chat-heart" aria-hidden="true"></i> Pedir intenção</a>'
);
?>

<?php if (!$dados->consentimento_LGPD): ?>
    <div class="aviso-lgpd mb-4">
        <i class="bi bi-shield-exclamation" aria-hidden="true"></i>
        <div class="flex-grow-1">
            <strong>Precisamos da sua autorização para usar seus dados.</strong>
            Sem ela, a secretaria manterá apenas o mínimo exigido. <a href="#privacidade">Ver opções de privacidade</a>
        </div>
    </div>
<?php endif; ?>

<div class="row g-4">

    <!-- ================= MINHAS INTENÇÕES ================= -->
    <div class="col-lg-7">
        <section class="cartao h-100" aria-labelledby="tMinhasIntencoes">
            <div class="cartao-cabecalho">
                <h2 id="tMinhasIntencoes"><i class="bi bi-chat-heart" aria-hidden="true"></i> Minhas intenções</h2>
            </div>
            <?php if ($intencoes): ?>
                <ul class="lista-simples">
                    <?php foreach ($intencoes as $i): ?>
                        <li>
                            <div class="d-flex flex-wrap gap-1 mb-1"><?= seloIntencao($i->tipo_Intencao) ?> <?= seloStatus($i->status) ?></div>
                            <div><?= e($i->nome_Descricao) ?></div>
                            <div class="texto-secundario">
                                <i class="bi bi-calendar3" aria-hidden="true"></i>
                                <?= $i->nome_Evento ? e(rotuloMissa($i)) : 'Missa a definir pela secretaria' ?>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <div class="vazio">
                    <i class="bi bi-chat-heart" aria-hidden="true"></i>
                    <h3>Nenhuma intenção ainda</h3>
                    <a href="pedir_intencao.php" class="btn btn-principal">Pedir a primeira</a>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <!-- ================= MEUS DADOS ================= -->
    <div class="col-lg-5">
        <section class="cartao h-100" aria-labelledby="tMeusDados">
            <div class="cartao-cabecalho">
                <h2 id="tMeusDados"><i class="bi bi-person-vcard" aria-hidden="true"></i> Meus dados</h2>
            </div>
            <dl class="cartao-corpo dados-lista mb-0">
                <dt>Nome</dt><dd><?= e($dados->nome) ?></dd>
                <dt>CPF</dt><dd><?= cpfMascarado($dados->CPF) ?> <span class="texto-secundario small">(mascarado)</span></dd>
                <dt>E-mail</dt><dd><?= e($dados->email) ?></dd>
                <dt>Telefone</dt><dd><?= e($dados->telefone ?: '—') ?></dd>
                <dt>Nascimento</dt><dd><?= dataBR($dados->data_Nascimento) ?></dd>
                <dt>Endereço</dt><dd><?= e(enderecoLinha($dados)) ?></dd>
            </dl>
            <p class="small texto-secundario px-3 pb-3 mb-0">Algum dado errado? Peça a correção na secretaria.</p>
        </section>
    </div>

    <!-- ================= SACRAMENTOS ================= -->
    <div class="col-lg-6">
        <section class="cartao h-100" aria-labelledby="tSacramentos">
            <div class="cartao-cabecalho">
                <h2 id="tSacramentos"><i class="bi bi-journal-bookmark" aria-hidden="true"></i> Meus sacramentos</h2>
            </div>
            <?php if ($sacramentos): ?>
                <ul class="lista-simples">
                    <?php foreach ($sacramentos as $s): ?>
                        <li class="d-flex justify-content-between gap-2 flex-wrap">
                            <div>
                                <?= seloSacramento($s->tipo_Sacramento) ?>
                                <div class="mt-1"><?= dataBR($s->data_Sacramento) ?> · <?= e($s->pastor_celebrante) ?></div>
                            </div>
                            <span class="texto-secundario small align-self-center">Livro <?= e($s->livro) ?>, fl. <?= e($s->folha) ?>, termo <?= e($s->termo) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p class="small texto-secundario px-3 pb-3 mb-0">Precisa de certidão? Solicite na secretaria paroquial.</p>
            <?php else: ?>
                <div class="vazio"><i class="bi bi-journal" aria-hidden="true"></i><p>Nenhum sacramento vinculado ao seu cadastro.</p></div>
            <?php endif; ?>
        </section>
    </div>

    <!-- ================= PASTORAIS + DÍZIMO ================= -->
    <div class="col-lg-6">
        <section class="cartao mb-4" aria-labelledby="tPastorais">
            <div class="cartao-cabecalho">
                <h2 id="tPastorais"><i class="bi bi-diagram-3" aria-hidden="true"></i> Minhas pastorais</h2>
            </div>
            <?php if ($pastorais): ?>
                <ul class="lista-simples">
                    <?php foreach ($pastorais as $p): ?>
                        <li><i class="bi <?= e($p->icone) ?>" aria-hidden="true"></i> <strong><?= e($p->nome) ?></strong> · <?= e($p->funcao) ?>
                            <?php if ($p->encontros): ?><div class="texto-secundario small"><?= e($p->encontros) ?></div><?php endif; ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="cartao-corpo mb-0 texto-secundario">Você ainda não participa de uma pastoral. <a href="pastorais.php">Conheça as pastorais</a>.</p>
            <?php endif; ?>
        </section>

        <?php if ($dados->dizimista): ?>
            <section class="cartao" aria-labelledby="tDizimo">
                <div class="cartao-cabecalho">
                    <h2 id="tDizimo"><i class="bi bi-coin" aria-hidden="true"></i> Meu dízimo em <?= $ano ?></h2>
                </div>
                <div class="cartao-corpo">
                    <div class="grade-meses">
                        <?php foreach (mesesAno() as $n => $nomeMes): $pago = isset($dizimoMeses[$n + 1]); ?>
                            <span class="mes-dizimo <?= $pago ? 'pago' : '' ?>" title="<?= $nomeMes ?>: <?= $pago ? 'contribuição registrada' : 'sem registro' ?>">
                                <i class="bi <?= $pago ? 'bi-check-circle-fill' : 'bi-circle' ?>" aria-hidden="true"></i>
                                <?= mb_substr($nomeMes, 0, 3) ?><span class="visually-hidden">: <?= $pago ? 'registrado' : 'sem registro' ?></span>
                            </span>
                        <?php endforeach; ?>
                    </div>
                    <p class="small texto-secundario mt-2 mb-0">Obrigado por sustentar a missão da Igreja. "Deus ama quem dá com alegria." (2Cor 9,7)</p>
                </div>
            </section>
        <?php endif; ?>
    </div>

    <!-- ================= SENHA ================= -->
    <div class="col-lg-6">
        <section class="cartao h-100" aria-labelledby="tSenha">
            <div class="cartao-cabecalho">
                <h2 id="tSenha"><i class="bi bi-key" aria-hidden="true"></i> Alterar senha</h2>
            </div>
            <form method="post" class="cartao-corpo validar" novalidate>
                <?= campoCsrf() ?>
                <input type="hidden" name="acao" value="senha">
                <div class="mb-2">
                    <label for="senha_atual" class="form-label">Senha atual</label>
                    <input type="password" name="senha_atual" id="senha_atual" class="form-control" required autocomplete="current-password">
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <label for="senha_nova" class="form-label">Nova senha</label>
                        <input type="password" name="senha_nova" id="senha_nova" class="form-control" required minlength="6" autocomplete="new-password">
                        <div class="invalid-feedback">Mínimo de 6 caracteres.</div>
                    </div>
                    <div class="col-sm-6">
                        <label for="senha_confirma" class="form-label">Repita a nova senha</label>
                        <input type="password" name="senha_confirma" id="senha_confirma" class="form-control" required minlength="6" autocomplete="new-password">
                    </div>
                </div>
                <button class="btn btn-principal"><i class="bi bi-check-lg" aria-hidden="true"></i> Salvar nova senha</button>
            </form>
        </section>
    </div>

    <!-- ================= PRIVACIDADE ================= -->
    <div class="col-lg-6" id="privacidade">
        <section class="cartao h-100" aria-labelledby="tPrivacidade">
            <div class="cartao-cabecalho">
                <h2 id="tPrivacidade"><i class="bi bi-shield-lock" aria-hidden="true"></i> Privacidade (LGPD)</h2>
            </div>
            <div class="cartao-corpo">
                <p>
                    Situação:
                    <?php if ($dados->consentimento_LGPD): ?>
                        <span class="selo tipo-c"><i class="bi bi-check-circle" aria-hidden="true"></i> Consentimento ativo</span>
                        <span class="texto-secundario small d-block mt-1">desde <?= dataBR($dados->data_Consentimento) ?></span>
                    <?php else: ?>
                        <span class="selo tipo-g"><i class="bi bi-x-circle" aria-hidden="true"></i> Sem consentimento</span>
                    <?php endif; ?>
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <form method="post">
                        <?= campoCsrf() ?>
                        <input type="hidden" name="acao" value="consentimento">
                        <?php if ($dados->consentimento_LGPD): ?>
                            <input type="hidden" name="valor" value="0">
                            <button class="btn btn-suave"><i class="bi bi-shield-x" aria-hidden="true"></i> Revogar consentimento</button>
                        <?php else: ?>
                            <input type="hidden" name="valor" value="1">
                            <button class="btn btn-principal"><i class="bi bi-shield-check" aria-hidden="true"></i> Autorizar uso dos meus dados</button>
                        <?php endif; ?>
                    </form>
                    <form method="post" onsubmit="return confirm('Registrar pedido de exclusão dos seus dados?');">
                        <?= campoCsrf() ?>
                        <input type="hidden" name="acao" value="exclusao">
                        <button class="btn btn-acao excluir"><i class="bi bi-trash3" aria-hidden="true"></i> Pedir exclusão dos dados</button>
                    </form>
                </div>
                <p class="small texto-secundario mt-3 mb-0"><a href="privacidade.php">Leia a política de privacidade</a>.</p>
            </div>
        </section>
    </div>
</div>

<?php require 'includes/layout_rodape.php'; ?>
