<?php
require 'includes/funcoes.php';
require 'includes/auth.php';

// Sair só por POST com código CSRF (um link malicioso não desloga ninguém)
verificarCsrf('index.php');

sair();
flash('sucesso', 'Você saiu do sistema. Até breve!');
redirecionar('index.php');
