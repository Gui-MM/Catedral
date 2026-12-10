<?php
// ==========================================================
// INÍCIO PADRÃO DAS PÁGINAS ADMINISTRATIVAS
// Carrega as funções, o login e BLOQUEIA quem não é administrador.
// Uso (no topo da página):  require '../includes/admin.php';
// ==========================================================
require_once __DIR__ . '/funcoes.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../conexao.php';

exigirAdmin();

// Ações que alteram dados (salvar, atualizar, excluir) chegam por POST:
// em todas elas o código CSRF é conferido automaticamente aqui.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf('listar.php');
}
