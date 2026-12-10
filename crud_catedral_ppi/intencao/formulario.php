<?php
require '../includes/admin.php';

// Usuários para o select
$usuarios = $conn->query("SELECT id_Usuario, nome FROM usuario ORDER BY nome")->fetchAll();

// Missas: as futuras e as dos últimos 30 dias
$missas = $conn->query("SELECT id_Evento, nome_Evento, data_evento, hora_evento FROM evento
                        WHERE tipo_Evento = 'Missa' AND data_evento >= CURDATE() - INTERVAL 30 DAY
                        ORDER BY data_evento, hora_evento")->fetchAll();
$intencao = null; // formulário em branco

$titulo = 'Nova intenção';
require '../includes/layout_topo.php';
cabecalhoPagina('Nova intenção', 'Registre um pedido de oração para as celebrações.', 'bi-chat-heart');
?>

<form method="post" action="salvar.php" class="cartao validar" novalidate>
    <?= campoCsrf() ?>
    <div class="cartao-corpo">
        <p class="small text-body-secondary">Campos com <span class="obrigatorio">*</span> são obrigatórios.</p>
        <?php require '_campos.php'; ?>
    </div>
    <div class="rodape-form">
        <a href="listar.php" class="btn btn-suave"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar</a>
        <button type="submit" class="btn btn-principal"><i class="bi bi-check-lg" aria-hidden="true"></i> Salvar intenção</button>
    </div>
</form>

<?php require '../includes/layout_rodape.php'; ?>
