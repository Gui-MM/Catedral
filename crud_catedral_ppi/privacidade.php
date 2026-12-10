<?php
require 'includes/funcoes.php';
require 'includes/auth.php';
require 'conexao.php';

// Para administradores: registro dos consentimentos (prova exigida pela LGPD)
$registros = [];
if (ehAdmin()) {
    $registros = $conn->query("SELECT * FROM consentimento ORDER BY data_Registro DESC LIMIT 100")->fetchAll();
}

$titulo = 'Privacidade e LGPD';
require 'includes/layout_topo.php';
cabecalhoPagina('Política de Privacidade', 'Como a ' . NOME_PAROQUIA . ' cuida dos seus dados – versão ' . VERSAO_TERMO_LGPD, 'bi-shield-lock');
?>

<div class="row g-4">
    <div class="col-lg-8">
        <article class="cartao cartao-corpo texto-politica">
            <p>A <?= e(NOME_PAROQUIA) ?> respeita a sua privacidade e segue a
               <strong>Lei Geral de Proteção de Dados (Lei nº 13.709/2018 – LGPD)</strong>.</p>

            <h2 class="h4">Quais dados coletamos</h2>
            <ul>
                <li><strong>Cadastro de fiéis:</strong> nome, CPF, data de nascimento, e-mail, telefone, endereço e estado civil.</li>
                <li><strong>Livro de sacramentos:</strong> dados de batismo, Primeira Eucaristia, Crisma e Matrimônio, incluindo pais e padrinhos, conforme o Direito Canônico.</li>
                <li><strong>Pedidos de intenção:</strong> o texto da intenção, seu nome e um contato.</li>
                <li><strong>Dízimo:</strong> valores e datas das contribuições.</li>
            </ul>

            <h2 class="h4">Dados sensíveis</h2>
            <p>Convicção religiosa e informações de saúde são <strong>dados sensíveis</strong>. Eles só são usados com o seu
               consentimento e para a finalidade informada. Nas intenções de saúde, recomendamos não citar diagnósticos.</p>

            <h2 class="h4">Para que usamos</h2>
            <ul>
                <li>Registrar e ler as intenções nas missas;</li>
                <li>Manter os registros sacramentais e emitir certidões;</li>
                <li>Organizar pastorais, catequese e o dízimo;</li>
                <li>Entrar em contato sobre os serviços que você solicitou.</li>
            </ul>
            <p>Não vendemos nem compartilhamos seus dados com terceiros para fins comerciais.</p>

            <h2 class="h4">Como protegemos</h2>
            <ul>
                <li>Acesso ao sistema somente com login e senha; senhas guardadas criptografadas;</li>
                <li>CPF exibido mascarado nas listagens (***.456.789-**);</li>
                <li>Registro de cada consentimento dado ou revogado (data, finalidade e versão do termo).</li>
            </ul>

            <h2 class="h4">Seus direitos</h2>
            <p>Você pode, a qualquer momento: confirmar quais dados temos, corrigi-los, revogar o consentimento e pedir a
               exclusão (respeitados os registros sacramentais, que a Igreja deve guardar permanentemente).
               Fiéis cadastrados podem fazer isso em <a href="minha_area.php">Minha área</a>; os demais, na secretaria paroquial.</p>
        </article>
    </div>

    <div class="col-lg-4">
        <aside class="cartao cartao-corpo">
            <h2 class="h5"><i class="bi bi-person-check" aria-hidden="true"></i> Encarregado de dados</h2>
            <p class="small mb-2">Secretaria Paroquial da <?= e(NOME_PAROQUIA) ?></p>
            <p class="small texto-secundario mb-0">Praça Pinheiro Machado · Centro · Santo Ângelo/RS</p>
        </aside>
    </div>
</div>

<?php if (ehAdmin()): ?>
    <section class="cartao mt-4" aria-labelledby="tituloRegistros">
        <div class="cartao-cabecalho">
            <h2 id="tituloRegistros"><i class="bi bi-clipboard-check" aria-hidden="true"></i> Registro de consentimentos</h2>
            <span class="selo selo-admin"><i class="bi bi-eye-slash" aria-hidden="true"></i> Visível só para administradores</span>
        </div>
        <div class="table-responsive">
            <table class="table tabela">
                <caption class="visually-hidden">Últimos 100 registros de consentimento</caption>
                <thead>
                    <tr>
                        <th scope="col">Data</th>
                        <th scope="col">Titular</th>
                        <th scope="col">Finalidade</th>
                        <th scope="col">Decisão</th>
                        <th scope="col" class="ocultar-celular">Termo / IP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registros as $r): ?>
                        <tr>
                            <td class="text-nowrap"><?= dataBR($r->data_Registro) ?> <span class="texto-secundario"><?= substr($r->data_Registro, 11, 5) ?></span></td>
                            <td><?= e($r->nome) ?><?= $r->email ? '<div class="texto-secundario">' . e($r->email) . '</div>' : '' ?></td>
                            <td><?= e($r->finalidade) ?></td>
                            <td><?= $r->aceito
                                ? '<span class="selo tipo-c"><i class="bi bi-check-circle" aria-hidden="true"></i> Aceitou</span>'
                                : '<span class="selo tipo-g"><i class="bi bi-x-circle" aria-hidden="true"></i> Revogou</span>' ?></td>
                            <td class="ocultar-celular texto-secundario">v<?= e($r->versao_Termo) ?> · <?= e($r->ip) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php endif; ?>

<?php require 'includes/layout_rodape.php'; ?>
