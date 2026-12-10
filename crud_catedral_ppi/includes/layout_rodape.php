<?php
// ==========================================================
// RODAPÉ DO LAYOUT
// ==========================================================
// Os dados do formulário só valem para uma exibição
limparFormulario();
?>
</main>

<!-- Janela de confirmação de exclusão (usada por todas as listas) -->
<div class="modal fade" id="modalExcluir" tabindex="-1" aria-labelledby="modalExcluirTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="post" id="formExcluir">
            <div class="modal-header border-0">
                <h2 class="modal-title h5" id="modalExcluirTitulo">
                    <i class="bi bi-exclamation-triangle-fill texto-perigo" aria-hidden="true"></i> Confirmar exclusão
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cancelar"></button>
            </div>
            <div class="modal-body">
                <p class="mb-1">Você está prestes a excluir:</p>
                <p class="fw-semibold fs-5 mb-2" id="modalExcluirNome"></p>
                <p class="text-body-secondary small mb-0">Esta ação não pode ser desfeita.</p>
                <input type="hidden" name="id" id="modalExcluirId">
                <?= campoCsrf() ?>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-perigo"><i class="bi bi-trash3" aria-hidden="true"></i> Sim, excluir</button>
            </div>
        </form>
    </div>
</div>

<footer class="rodape">
    <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
        <span>
            <img src="<?= $base ?>assets/img/emblema.svg" alt="" width="22" height="22">
            <?= e(NOME_PAROQUIA) ?> · <?= e(CIDADE_PAROQUIA) ?>
        </span>
        <span class="small"><a href="<?= $base ?>privacidade.php">Privacidade e LGPD</a> · "O Senhor é meu pastor, nada me faltará." — Sl 23,1</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $base ?>assets/js/catedral.js"></script>

</body>
</html>
