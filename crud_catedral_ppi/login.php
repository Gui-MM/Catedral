<?php
require 'includes/funcoes.php';
require 'includes/auth.php';
require 'conexao.php';

// Já está logado? Vai direto para a área certa
if ($u = usuarioLogado()) {
    redirecionar($u['tipo'] === 'A' ? 'painel.php' : 'minha_area.php');
}

// ----------------------------------------------------------
// Proteção contra tentativas repetidas (força bruta):
// após 5 erros, espera 60 segundos.
// ----------------------------------------------------------
const MAX_TENTATIVAS = 5;
const ESPERA_SEGUNDOS = 60;
$bloqueadoAte = $_SESSION['login_bloqueado_ate'] ?? 0;
$espera = max(0, $bloqueadoAte - time());

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf('login.php');

    if ($espera > 0) {
        flash('erro', "Muitas tentativas. Aguarde $espera segundos e tente de novo.");
        redirecionar('login.php');
    }

    $email = mb_strtolower(trim($_POST['email'] ?? ''));
    $senha = $_POST['senha'] ?? '';

    $stm = $conn->prepare("SELECT id_Usuario, nome, email, tipo_Usuario, senha FROM usuario WHERE email = :email");
    $stm->bindValue(':email', $email);
    $stm->execute();
    $linha = $stm->fetch();

    // password_verify compara a senha digitada com o hash guardado no banco
    if ($linha && password_verify($senha, $linha->senha)) {

        // se o algoritmo de hash do PHP evoluiu, atualiza o hash guardado
        if (password_needs_rehash($linha->senha, PASSWORD_DEFAULT)) {
            $up = $conn->prepare("UPDATE usuario SET senha = :s WHERE id_Usuario = :id");
            $up->execute([':s' => password_hash($senha, PASSWORD_DEFAULT), ':id' => $linha->id_Usuario]);
        }

        unset($_SESSION['login_tentativas'], $_SESSION['login_bloqueado_ate']);
        $voltar = $_SESSION['voltar_para'] ?? null;
        unset($_SESSION['voltar_para']);

        entrar($linha);
        flash('sucesso', 'Paz e bem, ' . explode(' ', $linha->nome)[0] . '!');

        // volta para a página que a pessoa tentou abrir (se for deste site)
        if ($voltar && strpos($voltar, '/') === 0 && strpos($voltar, '//') !== 0) {
            redirecionar($voltar);
        }
        redirecionar($linha->tipo_Usuario === 'A' ? 'painel.php' : 'minha_area.php');
    }

    // Falhou: mensagem genérica (não revela se o e-mail existe)
    $_SESSION['login_tentativas'] = ($_SESSION['login_tentativas'] ?? 0) + 1;
    if ($_SESSION['login_tentativas'] >= MAX_TENTATIVAS) {
        $_SESSION['login_bloqueado_ate'] = time() + ESPERA_SEGUNDOS;
        $_SESSION['login_tentativas'] = 0;
    }
    $_SESSION['old'] = ['email' => $email];
    flash('erro', 'E-mail ou senha incorretos.');
    redirecionar('login.php');
}

$titulo = 'Entrar';
require 'includes/layout_topo.php';
?>

<div class="row justify-content-center py-lg-4">
    <div class="col-md-8 col-lg-5">
        <div class="cartao cartao-login">
            <div class="text-center pt-4 px-4">
                <img src="assets/img/emblema.svg" alt="" width="72" height="72" class="mb-2">
                <h1 class="h2 mb-1">Entrar</h1>
                <p class="text-body-secondary">Acesse a área da secretaria ou a sua área de fiel.</p>
            </div>

            <form method="post" class="cartao-corpo validar" novalidate>
                <?= campoCsrf() ?>

                <?php if ($espera > 0): ?>
                    <div class="alert alert-warning d-flex gap-2" role="alert">
                        <i class="bi bi-hourglass-split" aria-hidden="true"></i>
                        <span>Muitas tentativas seguidas. Aguarde <strong><?= $espera ?> segundos</strong> para tentar de novo.</span>
                    </div>
                <?php endif; ?>

                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope" aria-hidden="true"></i></span>
                        <input type="email" name="email" id="email" class="form-control" required autocomplete="username"
                               value="<?= e(old('email')) ?>" autofocus>
                        <div class="invalid-feedback">Informe seu e-mail.</div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="senha" class="form-label">Senha</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock" aria-hidden="true"></i></span>
                        <input type="password" name="senha" id="senha" class="form-control" required autocomplete="current-password">
                        <button class="btn btn-suave" type="button" data-ver-senha="#senha" aria-label="Mostrar senha">
                            <i class="bi bi-eye" aria-hidden="true"></i>
                        </button>
                        <div class="invalid-feedback">Informe sua senha.</div>
                    </div>
                </div>

                <button type="submit" class="btn btn-principal w-100 btn-lg" <?= $espera > 0 ? 'disabled' : '' ?>>
                    <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Entrar
                </button>

                <p class="small text-body-secondary text-center mt-3 mb-0">
                    Não tem acesso ou esqueceu a senha? Procure a secretaria paroquial.<br>
                    Você também pode <a href="pedir_intencao.php">pedir uma intenção</a> sem cadastro.
                </p>
            </form>
        </div>
    </div>
</div>

<?php require 'includes/layout_rodape.php'; ?>
