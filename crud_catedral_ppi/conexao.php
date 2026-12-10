<?php

// ================================
// 1. DADOS DA CONEXÃO
// ================================

// endereço do servidor do banco de dados
// "localhost" significa: o banco está no próprio computador
$servername = "localhost";

// usuário do banco (no XAMPP geralmente é "root")
$username = "root";

// senha do banco (no XAMPP geralmente é vazia)
$password = "";

// nome do banco de dados que será usado
$dbname = "catedral_ppi";


// ================================
// 2. TENTATIVA DE CONEXÃO
// ================================

try {

    // cria a conexão com o banco usando PDO
    // utf8mb4 = suporta todos os acentos e caracteres especiais
    $conn = new PDO(
        "mysql:host=$servername;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    // define que erros devem ser exibidos como exceção
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // resultados como objeto por padrão ($linha->nome)
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

// ================================
// 3. TRATAMENTO DE ERRO
// ================================

} catch (PDOException $e) {

    http_response_code(500);
    echo '<!doctype html><html lang="pt-br"><head><meta charset="utf-8"><title>Banco indisponível</title>
          <style>body{font-family:system-ui,sans-serif;background:#faf7f2;color:#2b2326;display:grid;place-items:center;min-height:100vh;margin:0}
          .c{max-width:560px;background:#fff;border-radius:16px;padding:32px;box-shadow:0 10px 30px rgba(0,0,0,.08);border-top:6px solid #7a1f2b}
          code{background:#f3ece2;padding:2px 6px;border-radius:4px}</style></head><body><div class="c">
          <h1 style="margin-top:0">Não foi possível conectar ao banco</h1>
          <p>Verifique se o MySQL está ligado no XAMPP e se o banco <code>' . htmlspecialchars($dbname) . '</code> foi criado.</p>
          <p>Para criar o banco com dados de exemplo, importe o arquivo <code>banco/catedral_ppi.sql</code> no phpMyAdmin.</p>
          <p style="color:#8a7f82;font-size:.9em">Detalhe técnico: ' . htmlspecialchars($e->getMessage()) . '</p>
          </div></body></html>';

    exit;
}
