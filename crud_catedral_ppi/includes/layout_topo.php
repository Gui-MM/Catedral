<?php
// ==========================================================
// TOPO DO LAYOUT (cabeçalho HTML + barra de menu)
// ----------------------------------------------------------
// Antes de incluir, a página pode definir:
//   $titulo  -> texto da aba do navegador
// O menu muda conforme quem está acessando:
//   visitante · fiel (Minha área) · administrador (painel)
// ==========================================================
require_once __DIR__ . '/auth.php';

// Descobre se a página está na raiz ou dentro de uma pasta
// (usuario/, evento/...), para montar os links certos.
$raizProjeto = realpath(__DIR__ . '/..');
$pastaPagina = realpath(dirname($_SERVER['SCRIPT_FILENAME']));
$naRaiz = ($pastaPagina === $raizProjeto);
$base   = $naRaiz ? '' : '../';
$modulo = $naRaiz ? basename($_SERVER['SCRIPT_FILENAME'], '.php') : basename($pastaPagina);

$titulo  = $titulo ?? 'Sistema';
$logado  = usuarioLogado();
$admin   = $logado && $logado['tipo'] === 'A';

// Intenções aguardando aprovação (aparece como número no menu)
$pendentes = 0;
if ($admin && isset($conn)) {
    $pendentes = (int) $conn->query("SELECT COUNT(*) FROM intencao WHERE status = 'P'")->fetchColumn();
}

// Item de menu simples
function itemMenu($base, $ativo, $url, $icone, $texto, $extra = '')
{
    return '<li class="nav-item"><a class="nav-link' . ($ativo ? ' active' : '') . '"'
        . ($ativo ? ' aria-current="page"' : '')
        . ' href="' . $base . $url . '"><i class="bi ' . $icone . '" aria-hidden="true"></i> ' . $texto . $extra . '</a></li>';
}

// Menu suspenso: $itens = [[url, icone, texto, ativo], ...]
function menuSuspenso($base, $icone, $texto, array $itens, $extra = '')
{
    $ativo = false;
    foreach ($itens as $i) {
        $ativo = $ativo || !empty($i[3]);
    }
    $html = '<li class="nav-item dropdown"><a class="nav-link dropdown-toggle' . ($ativo ? ' active' : '') . '" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">'
        . '<i class="bi ' . $icone . '" aria-hidden="true"></i> ' . $texto . $extra . '</a><ul class="dropdown-menu">';
    foreach ($itens as $i) {
        if ($i === '-') {
            $html .= '<li><hr class="dropdown-divider"></li>';
            continue;
        }
        $html .= '<li><a class="dropdown-item' . (!empty($i[3]) ? ' active' : '') . '"' . (!empty($i[3]) ? ' aria-current="page"' : '')
            . ' href="' . $base . $i[0] . '"><i class="bi ' . $i[1] . '" aria-hidden="true"></i> ' . $i[2] . '</a></li>';
    }
    return $html . '</ul></li>';
}

// Cabeçalho padrão de cada página (título + botões de ação)
function cabecalhoPagina($titulo, $subtitulo, $icone, $acoes = '')
{
    echo '<header class="cabecalho-pagina">'
        . '<div class="d-flex align-items-center gap-3">'
        . '<span class="icone-pagina" aria-hidden="true"><i class="bi ' . $icone . '"></i></span>'
        . '<div><h1 class="titulo-pagina">' . e($titulo) . '</h1>'
        . ($subtitulo ? '<p class="subtitulo-pagina">' . e($subtitulo) . '</p>' : '')
        . '</div></div>'
        . ($acoes ? '<div class="acoes-pagina">' . $acoes . '</div>' : '')
        . '</header>';
}

$seloPendentes = $pendentes ? ' <span class="badge rounded-pill contador-menu" title="' . $pendentes . ' aguardando aprovação">' . $pendentes . '<span class="visually-hidden"> pendentes</span></span>' : '';
$script = basename($_SERVER['SCRIPT_FILENAME'], '.php');
?>
<!doctype html>
<html lang="pt-br" data-bs-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e(NOME_PAROQUIA) ?> de <?= e(CIDADE_PAROQUIA) ?>: horários de missa, agenda e pedidos de intenção.">
    <meta name="theme-color" content="#6b1d2a">
    <title><?= e($titulo) ?> · <?= e(NOME_PAROQUIA) ?></title>

    <!-- Aplica tema/acessibilidade ANTES de desenhar a página (evita "piscar" claro→escuro) -->
    <script>
        (function () {
            var d = document.documentElement;
            var tema = localStorage.getItem('cat-tema') || 'auto';
            var escuro = tema === 'escuro' || (tema === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches);
            d.setAttribute('data-bs-theme', escuro ? 'dark' : 'light');
            d.setAttribute('data-tema-escolhido', tema);
            d.setAttribute('data-daltonico', localStorage.getItem('cat-daltonico') || 'nao');
            d.setAttribute('data-fonte', localStorage.getItem('cat-fonte') || 'normal');
            d.setAttribute('data-contraste', localStorage.getItem('cat-contraste') || 'normal');
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= $base ?>assets/css/catedral.css" rel="stylesheet">
    <link rel="icon" href="<?= $base ?>assets/img/emblema.svg" type="image/svg+xml">
</head>

<body class="<?= $admin && !$naRaiz || $script === 'painel' ? 'area-admin' : 'area-publica' ?>">

<a class="pular-conteudo" href="#conteudo">Pular para o conteúdo</a>

<!-- ======================================================
     BARRA DE MENU
====================================================== -->
<nav class="navbar navbar-expand-xl barra-menu sticky-top" aria-label="Menu principal">
    <div class="container">

        <a class="navbar-brand marca" href="<?= $base ?><?= $admin ? 'painel.php' : 'index.php' ?>">
            <img src="<?= $base ?>assets/img/emblema.svg" alt="" width="38" height="38">
            <span>
                <strong><?= e(NOME_PAROQUIA) ?></strong>
                <small><?= e(CIDADE_PAROQUIA) ?></small>
            </span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal"
                aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menu">
            <i class="bi bi-list" aria-hidden="true"></i>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <?php if ($admin): ?>
                <!-- ============ MENU DO ADMINISTRADOR ============ -->
                <?= itemMenu($base, $modulo === 'painel', 'painel.php', 'bi-speedometer2', 'Painel') ?>
                <?= menuSuspenso($base, 'bi-chat-heart', 'Intenções', [
                    ['intencao/listar.php', 'bi-list-ul', 'Todas as intenções', $modulo === 'intencao' && $script === 'listar' && empty($_GET['status'])],
                    ['intencao/listar.php?status=P', 'bi-hourglass-split', 'Aguardando aprovação' . ($pendentes ? " ($pendentes)" : ''), $modulo === 'intencao' && ($_GET['status'] ?? '') === 'P'],
                    ['intencao/lista_missa.php', 'bi-printer', 'Lista para a missa', $modulo === 'intencao' && $script === 'lista_missa'],
                    '-',
                    ['intencao/formulario.php', 'bi-plus-lg', 'Nova intenção', $modulo === 'intencao' && $script === 'formulario'],
                ], $seloPendentes) ?>
                <?= menuSuspenso($base, 'bi-calendar-event', 'Agenda', [
                    ['evento/listar.php', 'bi-calendar3', 'Eventos e missas', $modulo === 'evento'],
                    ['horario/listar.php', 'bi-clock', 'Horários fixos de missa', $modulo === 'horario'],
                ]) ?>
                <?= itemMenu($base, $modulo === 'eclesiastico', 'eclesiastico/listar.php', 'bi-journal-bookmark', 'Sacramentos') ?>
                <?= menuSuspenso($base, 'bi-people', 'Comunidade', [
                    ['usuario/listar.php', 'bi-person-lines-fill', 'Fiéis e usuários', $modulo === 'usuario'],
                    ['pastoral/listar.php', 'bi-diagram-3', 'Pastorais e movimentos', $modulo === 'pastoral'],
                    ['dizimo/listar.php', 'bi-coin', 'Dízimo', $modulo === 'dizimo'],
                    '-',
                    ['endereco/listar.php', 'bi-geo-alt', 'Endereços', $modulo === 'endereco'],
                    ['privacidade.php', 'bi-shield-lock', 'Privacidade (LGPD)', $modulo === 'privacidade'],
                ]) ?>
            <?php else: ?>
                <!-- ============ MENU PÚBLICO / FIEL ============ -->
                <?= itemMenu($base, $modulo === 'index', 'index.php', 'bi-house-door', 'Início') ?>
                <?= itemMenu($base, $modulo === 'historia', 'historia.php', 'bi-bank', 'A Catedral') ?>
                <?= itemMenu($base, $modulo === 'horarios', 'horarios.php', 'bi-clock', 'Horários') ?>
                <?= itemMenu($base, $modulo === 'agenda', 'agenda.php', 'bi-calendar-event', 'Agenda') ?>
                <?= itemMenu($base, $modulo === 'pastorais', 'pastorais.php', 'bi-diagram-3', 'Pastorais') ?>
                <?= itemMenu($base, $modulo === 'pedir_intencao', 'pedir_intencao.php', 'bi-chat-heart', 'Pedir intenção') ?>
                <?php if ($logado): ?>
                    <?= itemMenu($base, $modulo === 'minha_area', 'minha_area.php', 'bi-person-circle', 'Minha área') ?>
                <?php endif; ?>
            <?php endif; ?>
            </ul>

            <div class="d-flex align-items-center gap-2 flex-wrap">

                <button type="button" class="btn btn-icone" id="btnTema"
                        aria-label="Alternar modo noturno" title="Alternar modo noturno (Alt+T)">
                    <i class="bi bi-moon-stars-fill icone-escuro" aria-hidden="true"></i>
                    <i class="bi bi-sun-fill icone-claro" aria-hidden="true"></i>
                </button>

                <div class="dropdown">
                    <button class="btn btn-icone" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside"
                            aria-expanded="false" aria-label="Opções de acessibilidade" title="Acessibilidade">
                        <i class="bi bi-universal-access-circle" aria-hidden="true"></i>
                    </button>

                    <div class="dropdown-menu dropdown-menu-end painel-acessibilidade p-3">
                        <h2 class="h6 mb-3"><i class="bi bi-universal-access" aria-hidden="true"></i> Acessibilidade</h2>

                        <fieldset class="mb-3">
                            <legend class="rotulo-painel">Tema</legend>
                            <div class="btn-group w-100" role="group">
                                <input type="radio" class="btn-check" name="tema" id="temaClaro" value="claro">
                                <label class="btn btn-outline-secondary btn-sm" for="temaClaro"><i class="bi bi-sun" aria-hidden="true"></i> Claro</label>
                                <input type="radio" class="btn-check" name="tema" id="temaEscuro" value="escuro">
                                <label class="btn btn-outline-secondary btn-sm" for="temaEscuro"><i class="bi bi-moon" aria-hidden="true"></i> Noturno</label>
                                <input type="radio" class="btn-check" name="tema" id="temaAuto" value="auto">
                                <label class="btn btn-outline-secondary btn-sm" for="temaAuto"><i class="bi bi-circle-half" aria-hidden="true"></i> Auto</label>
                            </div>
                        </fieldset>

                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" role="switch" id="chkDaltonico">
                            <label class="form-check-label" for="chkDaltonico">
                                Modo daltônico
                                <small class="d-block text-body-secondary">Cores seguras para protanopia, deuteranopia e tritanopia</small>
                            </label>
                        </div>

                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" role="switch" id="chkContraste">
                            <label class="form-check-label" for="chkContraste">
                                Alto contraste
                                <small class="d-block text-body-secondary">Bordas e textos mais fortes</small>
                            </label>
                        </div>

                        <fieldset>
                            <legend class="rotulo-painel">Tamanho do texto</legend>
                            <div class="btn-group w-100" role="group">
                                <input type="radio" class="btn-check" name="fonte" id="fonteNormal" value="normal">
                                <label class="btn btn-outline-secondary btn-sm" for="fonteNormal">A</label>
                                <input type="radio" class="btn-check" name="fonte" id="fonteGrande" value="grande">
                                <label class="btn btn-outline-secondary btn-sm fs-6" for="fonteGrande">A+</label>
                                <input type="radio" class="btn-check" name="fonte" id="fonteMaior" value="maior">
                                <label class="btn btn-outline-secondary btn-sm fs-5" for="fonteMaior">A++</label>
                            </div>
                        </fieldset>
                    </div>
                </div>

                <?php if ($logado): ?>
                    <!-- Usuário logado -->
                    <div class="dropdown">
                        <button class="btn btn-usuario dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="avatar avatar-pequeno" aria-hidden="true"><?= e(iniciais($logado['nome'])) ?></span>
                            <span class="d-none d-xl-inline"><?= e(explode(' ', $logado['nome'])[0]) ?></span>
                            <span class="visually-hidden">Menu do usuário <?= e($logado['nome']) ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text small">
                                <strong class="d-block"><?= e($logado['nome']) ?></strong>
                                <span class="text-body-secondary"><?= $admin ? 'Administrador(a)' : 'Fiel' ?></span>
                            </span></li>
                            <li><hr class="dropdown-divider"></li>
                            <?php if ($admin): ?>
                                <li><a class="dropdown-item" href="<?= $base ?>painel.php"><i class="bi bi-speedometer2" aria-hidden="true"></i> Painel</a></li>
                                <li><a class="dropdown-item" href="<?= $base ?>index.php"><i class="bi bi-globe2" aria-hidden="true"></i> Ver site público</a></li>
                            <?php endif; ?>
                            <li><a class="dropdown-item" href="<?= $base ?>minha_area.php"><i class="bi bi-person-circle" aria-hidden="true"></i> Minha área</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="post" action="<?= $base ?>logout.php">
                                    <?= campoCsrf() ?>
                                    <button class="dropdown-item"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Sair</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?= $base ?>login.php" class="btn btn-dourado btn-sm px-3">
                        <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Entrar
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Mensagens de retorno (salvo, excluído, erro...) -->
<div class="toast-container position-fixed top-0 end-0 p-3 mt-5" aria-live="polite" aria-atomic="true">
    <?php foreach (pegarFlashes() as $f):
        $cfg = [
            'sucesso' => ['bi-check-circle-fill', 'Tudo certo!'],
            'erro'    => ['bi-x-octagon-fill', 'Atenção'],
            'aviso'   => ['bi-exclamation-triangle-fill', 'Aviso'],
        ][$f['tipo']] ?? ['bi-info-circle-fill', 'Aviso'];
    ?>
        <div class="toast aviso-<?= e($f['tipo']) ?>" role="<?= $f['tipo'] === 'erro' ? 'alert' : 'status' ?>"
             data-bs-delay="<?= $f['tipo'] === 'erro' ? 9000 : 5000 ?>">
            <div class="toast-body d-flex gap-2 align-items-start">
                <i class="bi <?= $cfg[0] ?> fs-5" aria-hidden="true"></i>
                <div class="flex-grow-1"><strong class="d-block"><?= $cfg[1] ?></strong><?= e($f['mensagem']) ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Fechar"></button>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<main id="conteudo" class="container py-4" tabindex="-1">
