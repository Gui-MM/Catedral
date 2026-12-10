<?php

class Evento
{
    // ========================================
    // ATRIBUTOS
    // ========================================

    private $id_Evento;
    private $tipo_Evento;
    private $nome_Evento;
    private $data_evento;   // antes "data_batismo"
    private $hora_evento;
    private $descricao;
    private $id_Endereco;

    // ========================================
    // GETTERS
    // ========================================

    public function getId() {
        return $this->id_Evento;
    }

    public function getTipoEvento() {
        return $this->tipo_Evento;
    }

    public function getNomeEvento() {
        return $this->nome_Evento;
    }

    public function getDataEvento() {
        return $this->data_evento;
    }

    public function getHoraEvento() {
        return $this->hora_evento;
    }

    public function getDescricao() {
        return $this->descricao;
    }

    public function getIdEndereco() {
        return $this->id_Endereco;
    }

    // ========================================
    // SETTERS
    // ========================================

    public function setId($id) {
        $this->id_Evento = intval($id);
    }

    public function setTipoEvento($tipo_Evento) {
        $this->tipo_Evento = trim($tipo_Evento);
    }

    public function setNomeEvento($nome_Evento) {
        $this->nome_Evento = trim($nome_Evento);
    }

    public function setDataEvento($data_evento) {
        $this->data_evento = trim($data_evento);
    }

    public function setHoraEvento($hora_evento) {
        // campo opcional: vazio vira NULL; "19:30" vira "19:30:00"
        $hora = trim((string) $hora_evento);
        $this->hora_evento = $hora === '' ? null : substr($hora . ':00', 0, 8);
    }

    public function setDescricao($descricao) {
        $descricao = trim((string) $descricao);
        $this->descricao = $descricao === '' ? null : $descricao;
    }

    public function setIdEndereco($id_Endereco) {
        $this->id_Endereco = intval($id_Endereco);
    }
}
