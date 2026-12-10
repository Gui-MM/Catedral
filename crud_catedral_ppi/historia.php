<?php
// ==========================================================
// PÁGINA PÚBLICA: A CATEDRAL (história, arquitetura, padroeiro)
// Conteúdo estático; datas conferidas em fontes públicas
// (Diocese de Santo Ângelo, Wikipédia, Revista Memória em Rede/UFPel).
// ==========================================================
require 'includes/funcoes.php';
require 'includes/auth.php';
require 'conexao.php';

// Linha do tempo: ano => [título, texto, ícone]
$linhaDoTempo = [
    ['1706', 'Fundação da Redução de Santo Ângelo Custódio',
        'O padre jesuíta Diogo Haze e famílias guarani fundam a redução de Santo Ângelo Custódio, a última dos Sete Povos das Missões.', 'bi-tree'],
    ['1750', 'Tratado de Madri',
        'Portugal e Espanha trocam territórios e os Sete Povos passam ao domínio português. A resistência guarani leva à Guerra Guaranítica (1754–1756), marcada pela figura de Sepé Tiaraju.', 'bi-file-earmark-text'],
    ['1768', 'Expulsão dos jesuítas',
        'Com a saída da Companhia de Jesus, as reduções entram em declínio e muitas ficam em ruínas.', 'bi-hourglass-split'],
    ['1873', 'Nasce o município',
        'Sobre o antigo povoado missioneiro, Santo Ângelo torna-se município e a vida paroquial ganha nova força.', 'bi-buildings'],
    ['1929', 'Começa a construção da nova igreja',
        'Inicia-se, no mesmo chão da antiga igreja da redução, a obra do novo templo, inspirado na igreja de São Miguel Arcanjo.', 'bi-bricks'],
    ['1961', 'A igreja se torna Catedral',
        'O Papa João XXIII cria a Diocese de Santo Ângelo e a igreja matriz é elevada a Catedral Angelopolitana.', 'bi-award'],
    ['1971', 'Conclusão das torres',
        'As torres são concluídas, completando a fachada que hoje é símbolo da cidade.', 'bi-building-check'],
    ['Hoje', 'Fé, memória e acolhida',
        'A Catedral é sede da diocese, ponto de oração da comunidade e parada obrigatória de quem percorre a Rota das Missões.', 'bi-heart'],
];

// Padroeiros dos Sete Povos, representados nas imagens de pedra da fachada
$setePovos = [
    ['São Francisco de Borja', 1682],
    ['São Nicolau', 1687],
    ['São Luiz Gonzaga', 1687],
    ['São Miguel Arcanjo', 1687],
    ['São Lourenço Mártir', 1690],
    ['São João Batista', 1697],
    ['Santo Ângelo Custódio', 1706],
];

$titulo = 'A Catedral';
require 'includes/layout_topo.php';
cabecalhoPagina('A Catedral Angelopolitana', 'Três séculos de fé no coração das Missões.', 'bi-bank');
?>

<!-- ================= APRESENTAÇÃO ================= -->
<section class="heroi heroi-publico mb-4" aria-labelledby="tApresentacao">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <span class="sobretitulo">Santo Ângelo · Rio Grande do Sul</span>
            <h2 id="tApresentacao" class="h1">Uma catedral erguida sobre a história das Missões</h2>
            <p class="mb-0">
                A Catedral Angelopolitana fica onde, há mais de trezentos anos, os guarani e os jesuítas
                levantaram a igreja da Redução de Santo Ângelo Custódio. Seu nome vem de <em>Angelópolis</em>,
                "a cidade do Anjo", em homenagem ao Santo Anjo da Guarda, padroeiro da cidade e da diocese.
            </p>
        </div>
        <div class="col-lg-4">
            <div class="proxima-missa text-center">
                <span class="sobretitulo">Desde</span>
                <div class="quando" style="font-size:3rem">1706</div>
                <div><?= date('Y') - 1706 ?> anos de presença cristã neste chão</div>
            </div>
        </div>
    </div>
</section>

<div class="row g-4">
    <!-- ================= LINHA DO TEMPO ================= -->
    <div class="col-lg-7">
        <section class="cartao cartao-corpo h-100" aria-labelledby="tLinha">
            <h2 id="tLinha" class="h3 mb-3"><i class="bi bi-clock-history" aria-hidden="true"></i> Linha do tempo</h2>
            <ol class="linha-tempo">
                <?php foreach ($linhaDoTempo as [$ano, $tituloMarco, $texto, $icone]): ?>
                    <li>
                        <span class="marco" aria-hidden="true"><i class="bi <?= $icone ?>"></i></span>
                        <div>
                            <span class="ano"><?= e($ano) ?></span>
                            <h3><?= e($tituloMarco) ?></h3>
                            <p><?= e($texto) ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        </section>
    </div>

    <div class="col-lg-5 d-flex flex-column gap-4">
        <!-- ================= ARQUITETURA ================= -->
        <section class="cartao cartao-corpo" aria-labelledby="tArquitetura">
            <h2 id="tArquitetura" class="h3"><i class="bi bi-columns-gap" aria-hidden="true"></i> A fachada</h2>
            <p>
                A fachada reproduz a da igreja de São Miguel Arcanjo, projetada pelo irmão jesuíta
                Giovanni Battista Primoli e hoje Patrimônio Mundial da UNESCO, em São Miguel das Missões.
            </p>
            <p class="mb-2">Sobre o pórtico, sete imagens de pedra representam os padroeiros dos <strong>Sete Povos das Missões</strong>:</p>
            <ul class="lista-povos">
                <?php foreach ($setePovos as [$santo, $ano]): ?>
                    <li><span><?= e($santo) ?></span><span class="texto-secundario small"><?= $ano ?></span></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <!-- ================= PADROEIRO ================= -->
        <section class="cartao cartao-corpo" aria-labelledby="tPadroeiro">
            <h2 id="tPadroeiro" class="h3"><i class="bi bi-feather" aria-hidden="true"></i> O padroeiro</h2>
            <p>
                O <strong>Santo Anjo da Guarda</strong> (Santo Ângelo Custódio) lembra que Deus acompanha cada pessoa
                no caminho. Sua festa é celebrada em <strong>2 de outubro</strong>.
            </p>
            <blockquote class="versiculo mb-0">
                "Eis que envio um anjo diante de ti, para que te guarde pelo caminho."
                <footer class="small text-body-secondary mt-1" style="font-family:Inter,sans-serif;font-style:normal">Ex 23,20</footer>
            </blockquote>
        </section>
    </div>
</div>

<!-- ================= CONVITE ================= -->
<section class="faixa-intencao mt-4" aria-labelledby="tVisite">
    <div>
        <h2 id="tVisite">Venha conhecer de perto</h2>
        <p class="mb-0">A Catedral fica na Praça Pinheiro Machado, no Centro. Participe de uma celebração e reze conosco.</p>
    </div>
    <a href="horarios.php" class="btn btn-dourado btn-lg flex-shrink-0"><i class="bi bi-clock" aria-hidden="true"></i> Horários de missa</a>
</section>

<p class="small texto-secundario mt-3 mb-0">
    <i class="bi bi-info-circle" aria-hidden="true"></i>
    Texto informativo baseado em fontes públicas sobre a história das Missões e da Diocese de Santo Ângelo.
    Algumas datas variam conforme a fonte.
</p>

<?php require 'includes/layout_rodape.php'; ?>
