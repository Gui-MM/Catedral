<?php
// ==========================================================
// FUNÇÕES AUXILIARES USADAS EM TODO O SISTEMA
// ----------------------------------------------------------
// Este arquivo deve ser incluído no TOPO de cada página,
// antes de qualquer HTML, porque inicia a sessão (usada para
// as mensagens de sucesso/erro e para repreencher formulários).
// ==========================================================

if (session_status() === PHP_SESSION_NONE) {
    // cookie de sessão protegido: inacessível ao JavaScript e não enviado por outros sites
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

date_default_timezone_set('America/Sao_Paulo');

// Nome exibido em todo o sistema
const NOME_PAROQUIA = 'Catedral Angelopolitana';
const CIDADE_PAROQUIA = 'Santo Ângelo · RS';
const VERSAO_TERMO_LGPD = '1.0';

// ----------------------------------------------------------
// PROTEÇÃO CSRF
// Todo formulário POST leva um código secreto da sessão.
// Assim, outro site não consegue enviar formulários "em nome"
// de quem está logado.
// ----------------------------------------------------------
function tokenCsrf()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function campoCsrf()
{
    return '<input type="hidden" name="csrf" value="' . tokenCsrf() . '">';
}

function verificarCsrf($voltarPara = 'listar.php')
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals(tokenCsrf(), $_POST['csrf'] ?? '')) {
        flash('erro', 'Sua sessão expirou ou o formulário é inválido. Tente novamente.');
        redirecionar($voltarPara);
    }
}

// ----------------------------------------------------------
// Escapa texto para exibir com segurança no HTML (evita XSS)
// ----------------------------------------------------------
function e($valor)
{
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

// ----------------------------------------------------------
// Redireciona para outra página e encerra o script
// ----------------------------------------------------------
function redirecionar($url)
{
    header('Location: ' . $url);
    exit;
}

// ----------------------------------------------------------
// MENSAGENS "FLASH": gravadas antes de um redirecionamento e
// exibidas uma única vez na próxima página.
// tipo: sucesso | erro | aviso
// ----------------------------------------------------------
function flash($tipo, $mensagem)
{
    $_SESSION['flash'][] = ['tipo' => $tipo, 'mensagem' => $mensagem];
}

function pegarFlashes()
{
    $mensagens = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $mensagens;
}

// ----------------------------------------------------------
// DADOS ANTIGOS DO FORMULÁRIO: se a validação falhar, o que o
// usuário digitou volta preenchido (ninguém gosta de redigitar).
// ----------------------------------------------------------
function guardarFormulario(array $dados)
{
    unset($dados['senha'], $dados['csrf']); // nunca devolvemos senha para a tela
    $_SESSION['old'] = $dados;
}

function old($campo, $padrao = '')
{
    return $_SESSION['old'][$campo] ?? $padrao;
}

function limparFormulario()
{
    unset($_SESSION['old']);
}

// ----------------------------------------------------------
// Volta para o formulário com erro e mantém o que foi digitado
// ----------------------------------------------------------
function voltarComErro($url, $mensagem)
{
    guardarFormulario($_POST);
    flash('erro', $mensagem);
    redirecionar($url);
}

// ----------------------------------------------------------
// Datas: AAAA-MM-DD (banco)  ->  DD/MM/AAAA (tela)
// ----------------------------------------------------------
function dataBR($data)
{
    if (empty($data) || $data === '0000-00-00') {
        return '—';
    }
    $d = DateTime::createFromFormat('Y-m-d', substr($data, 0, 10));
    return $d ? $d->format('d/m/Y') : e($data);
}

// Data por extenso curta: "08 dez"
function dataCurta($data)
{
    $meses = ['jan', 'fev', 'mar', 'abr', 'mai', 'jun', 'jul', 'ago', 'set', 'out', 'nov', 'dez'];
    $d = DateTime::createFromFormat('Y-m-d', substr((string) $data, 0, 10));
    if (!$d) {
        return ['dia' => '--', 'mes' => '---'];
    }
    return ['dia' => $d->format('d'), 'mes' => $meses[(int) $d->format('n') - 1]];
}

// String vazia vira NULL (campos DATE opcionais no MySQL)
function vazioParaNull($valor)
{
    $valor = trim((string) ($valor ?? ''));
    return $valor === '' ? null : $valor;
}

// Data válida no formato AAAA-MM-DD?
function dataValida($data)
{
    $d = DateTime::createFromFormat('Y-m-d', (string) $data);
    return $d && $d->format('Y-m-d') === $data;
}

// ----------------------------------------------------------
// Máscaras de exibição
// ----------------------------------------------------------
function cpfFormatado($cpf)
{
    $cpf = preg_replace('/\D/', '', (string) $cpf);
    if (strlen($cpf) !== 11) {
        return e($cpf);
    }
    return substr($cpf, 0, 3) . '.' . substr($cpf, 3, 3) . '.' . substr($cpf, 6, 3) . '-' . substr($cpf, 9, 2);
}

// LGPD: mostra só os dígitos do meio (***.456.789-**)
function cpfMascarado($cpf)
{
    $cpf = preg_replace('/\D/', '', (string) $cpf);
    if (strlen($cpf) !== 11) {
        return '***';
    }
    return '***.' . substr($cpf, 3, 3) . '.' . substr($cpf, 6, 3) . '-**';
}

// Hora: 19:30:00 -> 19h30
function horaBR($hora)
{
    if (empty($hora)) {
        return '';
    }
    [$h, $m] = explode(':', $hora);
    return (int) $h . 'h' . ($m !== '00' ? $m : '');
}

// Dinheiro: 1234.5 -> R$ 1.234,50
function moeda($valor)
{
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}

function diasSemana()
{
    return ['Domingo', 'Segunda-feira', 'Terça-feira', 'Quarta-feira', 'Quinta-feira', 'Sexta-feira', 'Sábado'];
}

function mesesAno()
{
    return ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
}

// Data por extenso: 2026-12-08 -> "terça-feira, 8 de dezembro de 2026"
function dataExtenso($data, $comDiaSemana = true)
{
    $d = DateTime::createFromFormat('Y-m-d', substr((string) $data, 0, 10));
    if (!$d) {
        return '—';
    }
    $txt = (int) $d->format('j') . ' de ' . mb_strtolower(mesesAno()[(int) $d->format('n') - 1]) . ' de ' . $d->format('Y');
    return $comDiaSemana ? mb_strtolower(diasSemana()[(int) $d->format('w')]) . ', ' . $txt : $txt;
}

// ----------------------------------------------------------
// SACRAMENTOS
// rotulos: nomes dos campos que mudam conforme o sacramento
// ----------------------------------------------------------
function tiposSacramento()
{
    return [
        'B' => ['nome' => 'Batismo',             'icone' => 'bi-droplet-fill',  'classe' => 'tipo-e', 'padrinho' => 'Padrinho', 'madrinha' => 'Madrinha'],
        'E' => ['nome' => 'Primeira Eucaristia', 'icone' => 'bi-brightness-high', 'classe' => 'tipo-a', 'padrinho' => 'Padrinho (opcional)', 'madrinha' => 'Madrinha / Catequista'],
        'C' => ['nome' => 'Crisma',              'icone' => 'bi-fire',          'classe' => 'tipo-d', 'padrinho' => 'Padrinho', 'madrinha' => 'Madrinha'],
        'M' => ['nome' => 'Matrimônio',          'icone' => 'bi-gem',           'classe' => 'tipo-f', 'padrinho' => '1ª testemunha', 'madrinha' => '2ª testemunha'],
    ];
}

function tipoSacramento($letra)
{
    return tiposSacramento()[$letra] ?? tiposSacramento()['B'];
}

function seloSacramento($letra)
{
    $t = tipoSacramento($letra);
    return '<span class="selo ' . $t['classe'] . '"><i class="bi ' . $t['icone'] . '" aria-hidden="true"></i> ' . e($t['nome']) . '</span>';
}

// ----------------------------------------------------------
// EVENTOS
// ----------------------------------------------------------
function tiposEvento()
{
    return [
        'Missa'      => 'bi-brightness-alt-high',
        'Celebração' => 'bi-stars',
        'Sacramento' => 'bi-droplet',
        'Encontro'   => 'bi-people',
        'Formação'   => 'bi-book',
        'Festa'      => 'bi-balloon',
        'Outro'      => 'bi-calendar-event',
    ];
}

// ----------------------------------------------------------
// STATUS DA INTENÇÃO
// ----------------------------------------------------------
function statusIntencao()
{
    return [
        'P' => ['nome' => 'Aguardando', 'icone' => 'bi-hourglass-split', 'classe' => 'tipo-a'],
        'A' => ['nome' => 'Aprovada',   'icone' => 'bi-check-circle',    'classe' => 'tipo-c'],
        'R' => ['nome' => 'Recusada',   'icone' => 'bi-x-circle',        'classe' => 'tipo-g'],
    ];
}

function seloStatus($letra)
{
    $s = statusIntencao()[$letra] ?? statusIntencao()['P'];
    return '<span class="selo ' . $s['classe'] . '"><i class="bi ' . $s['icone'] . '" aria-hidden="true"></i> ' . $s['nome'] . '</span>';
}

// Texto curto para o select de missas: "Dom 13/12 · 10h · Missa Dominical"
function rotuloMissa($ev)
{
    $dias = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
    $d = DateTime::createFromFormat('Y-m-d', $ev->data_evento);
    return ($d ? $dias[(int) $d->format('w')] . ' ' . $d->format('d/m') : '') . ($ev->hora_evento ? ' · ' . horaBR($ev->hora_evento) : '') . ' · ' . $ev->nome_Evento;
}

// ----------------------------------------------------------
// LGPD – registra quem aceitou/revogou, para quê e quando
// ----------------------------------------------------------
function registrarConsentimento(PDO $conn, $idUsuario, $nome, $email, $finalidade, $aceito)
{
    $stmt = $conn->prepare("INSERT INTO consentimento (id_Usuario, nome, email, finalidade, aceito, versao_Termo, ip)
                            VALUES (:u, :n, :e, :f, :a, :v, :ip)");
    $stmt->bindValue(':u', $idUsuario, $idUsuario ? PDO::PARAM_INT : PDO::PARAM_NULL);
    $stmt->bindValue(':n', $nome);
    $stmt->bindValue(':e', $email ?: null);
    $stmt->bindValue(':f', $finalidade);
    $stmt->bindValue(':a', $aceito ? 1 : 0, PDO::PARAM_INT);
    $stmt->bindValue(':v', VERSAO_TERMO_LGPD);
    $stmt->bindValue(':ip', $_SERVER['REMOTE_ADDR'] ?? null);
    $stmt->execute();
}

function cepFormatado($cep)
{
    $cep = preg_replace('/\D/', '', (string) $cep);
    return strlen($cep) === 8 ? substr($cep, 0, 5) . '-' . substr($cep, 5) : e($cep);
}

// ----------------------------------------------------------
// Validação de CPF (dígitos verificadores)
// ----------------------------------------------------------
function cpfValido($cpf)
{
    $cpf = preg_replace('/\D/', '', (string) $cpf);
    if (strlen($cpf) !== 11 || preg_match('/^(\d)\1{10}$/', $cpf)) {
        return false;
    }
    for ($t = 9; $t < 11; $t++) {
        $soma = 0;
        for ($i = 0; $i < $t; $i++) {
            $soma += $cpf[$i] * (($t + 1) - $i);
        }
        $digito = ((10 * $soma) % 11) % 10;
        if ((int) $cpf[$t] !== $digito) {
            return false;
        }
    }
    return true;
}

// ----------------------------------------------------------
// TIPOS DE INTENÇÃO
// No banco fica só a letra (A..G); na tela mostramos o nome,
// um ícone e uma cor. A cor NUNCA é a única informação:
// sempre há texto + ícone (importante para daltônicos).
// ----------------------------------------------------------
function tiposIntencao()
{
    return [
        'A' => ['nome' => 'Ação de Graças',          'icone' => 'bi-sun',            'classe' => 'tipo-a'],
        'B' => ['nome' => 'Falecidos (Sufrágio)',    'icone' => 'bi-flower1',        'classe' => 'tipo-b'],
        'C' => ['nome' => 'Saúde e Cura',            'icone' => 'bi-heart-pulse',    'classe' => 'tipo-c'],
        'D' => ['nome' => 'Aniversário',             'icone' => 'bi-cake2',          'classe' => 'tipo-d'],
        'E' => ['nome' => 'Bodas / Matrimônio',      'icone' => 'bi-gem',        'classe' => 'tipo-e'],
        'F' => ['nome' => 'Família',                 'icone' => 'bi-house-heart',    'classe' => 'tipo-f'],
        'G' => ['nome' => 'Intenção Particular',     'icone' => 'bi-chat-heart',     'classe' => 'tipo-g'],
    ];
}

function tipoIntencao($letra)
{
    $tipos = tiposIntencao();
    return $tipos[$letra] ?? ['nome' => 'Outro (' . $letra . ')', 'icone' => 'bi-question-circle', 'classe' => 'tipo-g'];
}

// Selo (badge) do tipo de intenção: ícone + texto
function seloIntencao($letra)
{
    $t = tipoIntencao($letra);
    return '<span class="selo ' . $t['classe'] . '"><i class="bi ' . $t['icone'] . '" aria-hidden="true"></i> ' . e($t['nome']) . '</span>';
}

// ----------------------------------------------------------
// Listas fixas usadas em selects
// ----------------------------------------------------------
function opcoesEstadoCivil()
{
    return ['Solteiro(a)', 'Casado(a)', 'Divorciado(a)', 'Viúvo(a)', 'Religioso(a)', 'Outro'];
}

function listaUF()
{
    return ['AC', 'AL', 'AP', 'AM', 'BA', 'CE', 'DF', 'ES', 'GO', 'MA', 'MT', 'MS', 'MG', 'PA', 'PB',
            'PR', 'PE', 'PI', 'RJ', 'RN', 'RS', 'RO', 'RR', 'SC', 'SP', 'SE', 'TO'];
}

// Texto do endereço em uma linha
function enderecoLinha($obj)
{
    if (empty($obj->rua)) {
        return '—';
    }
    $txt = $obj->rua;
    if (!empty($obj->numero)) {
        $txt .= ', ' . $obj->numero;
    }
    if (!empty($obj->cidade)) {
        $txt .= ' – ' . $obj->cidade . (!empty($obj->UF) ? '/' . $obj->UF : '');
    }
    return $txt;
}

// Iniciais do nome para o "avatar" (ex.: Maria Souza -> MS)
function iniciais($nome)
{
    $partes = preg_split('/\s+/', trim((string) $nome));
    $ini = mb_substr($partes[0] ?? '', 0, 1);
    if (count($partes) > 1) {
        $ini .= mb_substr(end($partes), 0, 1);
    }
    return mb_strtoupper($ini);
}

// ----------------------------------------------------------
// Erro do banco em linguagem humana
// 23000 = violação de integridade (chave estrangeira / duplicado)
// ----------------------------------------------------------
function mensagemErroBanco(PDOException $e, $contexto = 'registro')
{
    if ($e->getCode() == 23000) {
        $msg = $e->getMessage();
        if (stripos($msg, 'Duplicate') !== false) {
            if (stripos($msg, 'CPF') !== false) {
                return 'Já existe um usuário cadastrado com este CPF.';
            }
            if (stripos($msg, 'email') !== false) {
                return 'Já existe um usuário cadastrado com este e-mail.';
            }
            return 'Já existe um ' . $contexto . ' com estes dados.';
        }
        if (stripos($msg, 'foreign key') !== false) {
            return 'Não é possível excluir este ' . $contexto . ' porque ele está sendo usado em outro cadastro. Remova os vínculos primeiro.';
        }
    }
    return 'Erro no banco de dados: ' . $e->getMessage();
}
