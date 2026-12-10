<?php

class Dizimo
{
    // ========================================
    // ATRIBUTOS
    // ========================================

    private $id_Dizimo;
    private $id_Usuario;
    private $competencia;       // mês de referência, sempre dia 1 (2026-12-01)
    private $valor;
    private $data_Pagamento;
    private $forma_Pagamento;

    // ========================================
    // GETTERS
    // ========================================

    public function getId() { return $this->id_Dizimo; }
    public function getIdUsuario() { return $this->id_Usuario; }
    public function getCompetencia() { return $this->competencia; }
    public function getValor() { return $this->valor; }
    public function getDataPagamento() { return $this->data_Pagamento; }
    public function getFormaPagamento() { return $this->forma_Pagamento; }

    // ========================================
    // SETTERS
    // ========================================

    public function setId($id) { $this->id_Dizimo = intval($id); }
    public function setIdUsuario($id) { $this->id_Usuario = intval($id); }

    public function setCompetencia($mes) {
        // aceita "2026-12" (campo type="month") ou "2026-12-01"
        $this->competencia = substr(trim($mes), 0, 7) . '-01';
    }

    public function setValor($valor) {
        // aceita "1.234,50" (padrão brasileiro) ou "1234.50"
        $valor = trim((string) $valor);
        if (strpos($valor, ',') !== false) {
            $valor = str_replace(['.', ','], ['', '.'], $valor);      // 1.234,50 -> 1234.50
        } elseif (preg_match('/^\d{1,3}(\.\d{3})+$/', $valor)) {
            $valor = str_replace('.', '', $valor);                    // 1.234 -> 1234 (ponto de milhar)
        }
        $this->valor = round((float) $valor, 2);
    }

    public function setDataPagamento($data) { $this->data_Pagamento = trim($data); }
    public function setFormaPagamento($forma) { $this->forma_Pagamento = trim($forma); }

    public static function formas() {
        return ['Pix', 'Dinheiro', 'Cartão', 'Transferência', 'Envelope'];
    }
}
