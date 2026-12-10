<?php
// ==========================================================
// CERTIDÃO SACRAMENTAL (A4, pronta para imprimir / salvar em PDF)
// Usa o "Salvar como PDF" do próprio navegador: não precisa de
// nenhuma biblioteca extra instalada no servidor.
// ==========================================================
require '../includes/admin.php';

$stm = $conn->prepare("SELECT * FROM eclesiastico WHERE id_Eclesiastico = :id");
$stm->execute([':id' => (int) ($_GET['id'] ?? 0)]);
$r = $stm->fetch();

if (!$r) {
    flash('erro', 'Registro não encontrado.');
    redirecionar('listar.php');
}

$t = tipoSacramento($r->tipo_Sacramento);
$b = fn($txt) => '<strong>' . e($txt) . '</strong>';                // destaque
$ou = fn($txt) => $txt ? $b($txt) : '<span class="lacuna">não consta</span>';

// ----------------------------------------------------------
// Texto da certidão conforme o sacramento
// ----------------------------------------------------------
$livroTxt = 'o Livro de Registros de ' . $t['nome'] . ' nº ' . $b($r->livro) . ', à folha ' . $b($r->folha) . ', sob o termo nº ' . $b($r->termo);
$filiacao = ($r->nome_Pai || $r->nome_Mae)
    ? ', filho(a) de ' . implode(' e de ', array_map($b, array_filter([$r->nome_Pai, $r->nome_Mae])))
    : '';
$nascimento = $r->data_Nascimento ? ', nascido(a) em ' . $b(dataExtenso($r->data_Nascimento, false)) : '';
$natural = $r->naturalidade ? ', natural de ' . $b($r->naturalidade) : '';
$data = $b(dataExtenso($r->data_Sacramento, false));
$celebrante = $b($r->pastor_celebrante);

switch ($r->tipo_Sacramento) {
    case 'M':
        $corpo = "Certificamos que, revendo $livroTxt, consta que receberam o Sacramento do <strong>Matrimônio</strong>, em $data, "
            . "nesta " . e(NOME_PAROQUIA) . ", " . $b($r->nome_Fiel) . "$filiacao, e " . $b($r->nome_Conjuge)
            . ", tendo assistido ao ato, como testemunha qualificada da Igreja, $celebrante"
            . ($r->padrinho || $r->madrinha ? '. Foram testemunhas: ' . implode(' e ', array_map($b, array_filter([$r->padrinho, $r->madrinha]))) : '') . '.';
        break;
    case 'C':
        $corpo = "Certificamos que, revendo $livroTxt, consta que " . $b($r->nome_Fiel) . "$nascimento$natural$filiacao, "
            . "recebeu o Sacramento da <strong>Confirmação (Crisma)</strong> em $data, nesta " . e(NOME_PAROQUIA) . ", "
            . "conferido por $celebrante"
            . ($r->padrinho || $r->madrinha ? ', sendo padrinho/madrinha ' . implode(' e ', array_map($b, array_filter([$r->padrinho, $r->madrinha]))) : '') . '.';
        break;
    case 'E':
        $corpo = "Certificamos que, revendo $livroTxt, consta que " . $b($r->nome_Fiel) . "$nascimento$natural$filiacao, "
            . "recebeu pela primeira vez a <strong>Sagrada Eucaristia</strong> em $data, nesta " . e(NOME_PAROQUIA) . ", "
            . "em celebração presidida por $celebrante.";
        break;
    default: // Batismo
        $corpo = "Certificamos que, revendo $livroTxt, consta que " . $b($r->nome_Fiel) . "$nascimento$natural$filiacao, "
            . "foi solenemente <strong>batizado(a)</strong> em $data, nesta " . e(NOME_PAROQUIA) . ", por $celebrante, "
            . "sendo padrinhos " . $ou($r->padrinho) . " e " . $ou($r->madrinha) . '.';
}

// Nome do arquivo sugerido ao salvar em PDF
$nomeArquivo = 'Certidao_' . str_replace(' ', '_', $t['nome']) . '_' . preg_replace('/[^A-Za-z0-9]+/', '_', iconv('UTF-8', 'ASCII//TRANSLIT', $r->nome_Fiel));
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($nomeArquivo) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,500&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../assets/css/certidao.css" rel="stylesheet">
</head>
<body>

<div class="barra-acoes" role="toolbar" aria-label="Ações da certidão">
    <a href="listar.php" class="botao secundario"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar</a>
    <span class="dica"><i class="bi bi-info-circle" aria-hidden="true"></i> Para gerar o PDF, clique em Imprimir e escolha <strong>"Salvar como PDF"</strong>.</span>
    <button type="button" class="botao" onclick="window.print()"><i class="bi bi-printer" aria-hidden="true"></i> Imprimir / Salvar PDF</button>
</div>

<main class="pagina-a4">
    <div class="moldura">
        <header class="topo">
            <img src="../assets/img/emblema.svg" alt="Emblema da Catedral" width="86" height="86">
            <div class="instituicao">Diocese de Santo Ângelo</div>
            <div class="paroquia"><?= e(NOME_PAROQUIA) ?></div>
            <div class="cidade">Santo Ângelo · Rio Grande do Sul</div>
        </header>

        <h1>Certidão de <?= e($t['nome']) ?></h1>
        <div class="ornamento" aria-hidden="true">✠</div>

        <p class="corpo"><?= $corpo ?></p>

        <?php if ($r->observacoes): ?>
            <p class="anotacoes"><strong>Anotações à margem:</strong> <?= e($r->observacoes) ?></p>
        <?php endif; ?>

        <p class="fecho">O referido é verdade e dou fé.</p>

        <p class="local-data">Santo Ângelo, <?= e(dataExtenso(date('Y-m-d'), false)) ?>.</p>

        <div class="assinaturas">
            <div><span class="linha"></span>Pároco</div>
            <div><span class="linha"></span>Secretaria Paroquial</div>
        </div>

        <footer class="rodape-certidao">
            <span>Livro <?= e($r->livro) ?> · Folha <?= e($r->folha) ?> · Termo <?= e($r->termo) ?></span>
            <span>Válida com assinatura e carimbo da paróquia</span>
        </footer>
    </div>
</main>

</body>
</html>
