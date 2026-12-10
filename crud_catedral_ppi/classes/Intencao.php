<?php

class Intencao
{
    // ========================================
    // ATRIBUTOS
    // ========================================

    private $id_Intencao;
    private $tipo_Intencao;
    private $id_Usuario;           // fiel cadastrado (pode ser nulo em pedidos online)
    private $id_Evento;            // missa em que será lida (pode ser nulo)
    private $nome_Descricao;
    private $nome_Solicitante;     // quem pediu, quando não é fiel cadastrado
    private $contato_Solicitante;
    private $status = 'A';         // P = pendente, A = aprovada, R = recusada
    private $origem = 'S';         // S = secretaria, O = online

    // ========================================
    // GETTERS
    // ========================================

    public function getId() {
        return $this->id_Intencao;
    }

    public function getTipoIntencao() {
        return $this->tipo_Intencao;
    }

    public function getIdUsuario() {
        return $this->id_Usuario;
    }

    public function getIdEvento() {
        return $this->id_Evento;
    }

    public function getNomeDescricao() {
        return $this->nome_Descricao;
    }

    public function getNomeSolicitante() {
        return $this->nome_Solicitante;
    }

    public function getContatoSolicitante() {
        return $this->contato_Solicitante;
    }

    public function getStatus() {
        return $this->status;
    }

    public function getOrigem() {
        return $this->origem;
    }

    // ========================================
    // SETTERS
    // ========================================

    public function setId($id) {
        $this->id_Intencao = intval($id);
    }

    public function setTipoIntencao($tipo_Intencao) {
        $this->tipo_Intencao = trim($tipo_Intencao);
    }

    public function setIdUsuario($id_Usuario) {
        $this->id_Usuario = ($id_Usuario === '' || $id_Usuario === null) ? null : intval($id_Usuario);
    }

    public function setIdEvento($id_Evento) {
        $this->id_Evento = ($id_Evento === '' || $id_Evento === null) ? null : intval($id_Evento);
    }

    public function setNomeDescricao($nome_Descricao) {
        $this->nome_Descricao = trim($nome_Descricao);
    }

    public function setNomeSolicitante($nome) {
        $nome = trim((string) $nome);
        $this->nome_Solicitante = $nome === '' ? null : $nome;
    }

    public function setContatoSolicitante($contato) {
        $contato = trim((string) $contato);
        $this->contato_Solicitante = $contato === '' ? null : $contato;
    }

    public function setStatus($status) {
        $this->status = in_array($status, ['P', 'A', 'R'], true) ? $status : 'P';
    }

    public function setOrigem($origem) {
        $this->origem = $origem === 'O' ? 'O' : 'S';
    }
}
