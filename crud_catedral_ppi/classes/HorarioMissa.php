<?php

class HorarioMissa
{
    // ========================================
    // ATRIBUTOS
    // ========================================

    private $id_Horario;
    private $dia_Semana;   // 0 = domingo ... 6 = sábado
    private $hora;
    private $descricao;
    private $id_Endereco;

    // ========================================
    // GETTERS
    // ========================================

    public function getId() { return $this->id_Horario; }
    public function getDiaSemana() { return $this->dia_Semana; }
    public function getHora() { return $this->hora; }
    public function getDescricao() { return $this->descricao; }
    public function getIdEndereco() { return $this->id_Endereco; }

    // ========================================
    // SETTERS
    // ========================================

    public function setId($id) { $this->id_Horario = intval($id); }

    public function setDiaSemana($dia) {
        $dia = intval($dia);
        $this->dia_Semana = ($dia >= 0 && $dia <= 6) ? $dia : 0;
    }

    public function setHora($hora) { $this->hora = substr(trim($hora) . ':00', 0, 8); }

    public function setDescricao($descricao) {
        $descricao = trim((string) $descricao);
        $this->descricao = $descricao === '' ? null : $descricao;
    }

    public function setIdEndereco($id) {
        $this->id_Endereco = ($id === '' || $id === null) ? null : intval($id);
    }
}
