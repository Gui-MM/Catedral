// ==========================================================
// CÁLCULO DAS ESTATÍSTICAS DAS INTENÇÕES
// ==========================================================
// Este arquivo é usado de dois jeitos:
//   1) pelo Web Worker (estatisticas_worker.js), numa thread separada;
//   2) direto na página, para mostrar como ela trava sem o worker.
// Por isso a função não mexe na tela (o worker não tem acesso ao DOM):
// ela só recebe os dados e devolve o resultado.

// Quantidade de voltas do laço que simula um cálculo pesado.
// 300 milhões ≈ 3 a 5 segundos num computador comum.
var VOLTAS_TRABALHO_PESADO = 300000000;

/**
 * @param {Array}    intencoes  [{tipo, status, origem, data, missa}, ...]
 * @param {Function} progresso  opcional, recebe um número de 0 a 100
 */
function calcularEstatisticas(intencoes, progresso) {
    var inicio = Date.now();

    // ---------- 1. trabalho pesado simulado ----------
    var etapas = 20;
    var porEtapa = VOLTAS_TRABALHO_PESADO / etapas;
    var lixo = 0;
    for (var etapa = 1; etapa <= etapas; etapa++) {
        for (var i = 0; i < porEtapa; i++) {
            lixo = (lixo + Math.sqrt(i)) % 1000003;
        }
        if (progresso) progresso(Math.round((etapa / etapas) * 100));
    }

    // ---------- 2. as estatísticas de verdade ----------
    var porStatus = {}, porTipo = {}, porOrigem = {}, porMes = {}, porMissa = {};
    var semMissa = 0;

    intencoes.forEach(function (it) {
        porStatus[it.status] = (porStatus[it.status] || 0) + 1;
        porTipo[it.tipo] = (porTipo[it.tipo] || 0) + 1;
        porOrigem[it.origem] = (porOrigem[it.origem] || 0) + 1;

        var mes = String(it.data || '').slice(0, 7); // "2026-12"
        if (mes) porMes[mes] = (porMes[mes] || 0) + 1;

        if (it.missa) porMissa[it.missa] = (porMissa[it.missa] || 0) + 1;
        else semMissa++;
    });

    var total = intencoes.length;
    var qtdMissas = Object.keys(porMissa).length;
    var comMissa = total - semMissa;

    return {
        total: total,
        porStatus: porStatus,
        porTipo: porTipo,
        porOrigem: porOrigem,
        percentualOnline: total ? Math.round(((porOrigem.O || 0) / total) * 100) : 0,
        mediaPorMissa: qtdMissas ? (comMissa / qtdMissas) : 0,
        qtdMissas: qtdMissas,
        semMissa: semMissa,
        tipoMaisPedido: maiorChave(porTipo),
        mesMaisPedidos: maiorChave(porMes),
        tempoMs: Date.now() - inicio,
        conferencia: Math.round(lixo) // só para o laço não ser descartado pelo navegador
    };
}

// devolve {chave, valor} do maior valor de um objeto de contagem
function maiorChave(contagem) {
    var melhor = null;
    Object.keys(contagem).forEach(function (k) {
        if (!melhor || contagem[k] > melhor.valor) melhor = { chave: k, valor: contagem[k] };
    });
    return melhor;
}
