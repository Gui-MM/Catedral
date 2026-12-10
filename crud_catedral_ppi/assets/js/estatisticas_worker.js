// ==========================================================
// WEB WORKER: roda numa thread separada da página
// ==========================================================
// A página envia as intenções com worker.postMessage(lista).
// Aqui o cálculo pesado acontece sem travar a tela, e o resultado
// volta para a página com postMessage.

importScripts('estatisticas_calculo.js');

self.onmessage = function (evento) {
    var resultado = calcularEstatisticas(evento.data, function (porcento) {
        self.postMessage({ tipo: 'progresso', valor: porcento });
    });
    self.postMessage({ tipo: 'fim', resultado: resultado });
};
