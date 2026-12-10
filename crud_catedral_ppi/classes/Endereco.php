<?php

class Endereco
{
    // ========================================
    // ATRIBUTOS
    // ========================================

    private $id_Endereco;
    private $rua;
    private $numero;
    private $bairro;
    private $cidade;
    private $UF;
    private $CEP;

    // ========================================
    // GETTERS
    // ========================================

    public function getId() {
        return $this->id_Endereco;
    }

    public function getRua() {
        return $this->rua;
    }

    public function getNumero() {
        return $this->numero;
    }

    public function getBairro() {
        return $this->bairro;
    }

    public function getCidade() {
        return $this->cidade;
    }

    public function getUF() {
        return $this->UF;
    }

    public function getCEP() {
        return $this->CEP;
    }

    // ========================================
    // SETTERS
    // ========================================

    public function setId($id) {
        $this->id_Endereco = intval($id);
    }

    public function setRua($rua) {
        $this->rua = trim($rua);
    }

    public function setNumero($numero) {
        $this->numero = trim($numero);
    }

    public function setBairro($bairro) {
        $this->bairro = trim($bairro);
    }

    public function setCidade($cidade) {
        $this->cidade = trim($cidade);
    }

    public function setUF($uf) {
        // deixa sempre a sigla em maiúsculo (ex: rs -> RS)
        $this->UF = strtoupper(trim($uf));
    }

    public function setCEP($cep) {
        // remove qualquer caractere que não seja número (ex: 90.020-001 -> 90020001)
        $this->CEP = preg_replace('/[^0-9]/', '', $cep);
    }
}
