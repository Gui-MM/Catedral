<?php
// ==========================================================
// LOGIN E PERFIS
// ----------------------------------------------------------
// Perfis (coluna usuario.tipo_Usuario):
//   A = Administrador -> acessa o painel e todos os cadastros
//   N = Fiel          -> acessa apenas a "Minha área"
// Visitantes (sem login) veem só o site público.
// ==========================================================

// Tempo máximo sem uso antes de deslogar (em segundos)
const TEMPO_SESSAO = 60 * 60 * 2; // 2 horas

// Retorna os dados do usuário logado (ou null)
function usuarioLogado()
{
    if (empty($_SESSION['usuario'])) {
        return null;
    }
    // expira sessão parada há muito tempo
    if (time() - ($_SESSION['usuario']['ultimo_acesso'] ?? 0) > TEMPO_SESSAO) {
        unset($_SESSION['usuario']);
        flash('aviso', 'Sua sessão expirou por inatividade. Entre novamente.');
        return null;
    }
    $_SESSION['usuario']['ultimo_acesso'] = time();
    return $_SESSION['usuario'];
}

function ehAdmin()
{
    $u = usuarioLogado();
    return $u && $u['tipo'] === 'A';
}

// Grava o usuário na sessão após conferir a senha
function entrar($linha)
{
    session_regenerate_id(true); // evita "sequestro" da sessão antiga
    $_SESSION['usuario'] = [
        'id'            => (int) $linha->id_Usuario,
        'nome'          => $linha->nome,
        'email'         => $linha->email,
        'tipo'          => $linha->tipo_Usuario,
        'ultimo_acesso' => time(),
    ];
}

function sair()
{
    $_SESSION = [];
    session_regenerate_id(true);
}

// Caminho até a raiz do projeto ("" ou "../"), para redirecionar
function raizRelativa()
{
    $raiz = realpath(__DIR__ . '/..');
    return realpath(dirname($_SERVER['SCRIPT_FILENAME'])) === $raiz ? '' : '../';
}

// Bloqueia quem não está logado
function exigirLogin()
{
    if (!usuarioLogado()) {
        $_SESSION['voltar_para'] = $_SERVER['REQUEST_URI'];
        flash('aviso', 'Entre com seu e-mail e senha para continuar.');
        redirecionar(raizRelativa() . 'login.php');
    }
}

// Bloqueia quem não é administrador
function exigirAdmin()
{
    exigirLogin();
    if (!ehAdmin()) {
        flash('erro', 'Esta área é restrita à secretaria e aos administradores.');
        redirecionar(raizRelativa() . 'minha_area.php');
    }
}
