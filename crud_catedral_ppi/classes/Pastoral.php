<?php

class Pastoral
{
    // ========================================
    // ATRIBUTOS
    // ========================================

    private $id_Pastoral;
    private $nome;
    private $descricao;
    private $encontros;
    private $icone = 'bi-people';
    private $id_Coordenador;
    private $ativa = 1;

    // ========================================
    // GETTERS
    // ========================================

    public function getId() { return $this->id_Pastoral; }
    public function getNome() { return $this->nome; }
    public function getDescricao() { return $this->descricao; }
    public function getEncontros() { return $this->encontros; }
    public function getIcone() { return $this->icone; }
    public function getIdCoordenador() { return $this->id_Coordenador; }
    public function getAtiva() { return $this->ativa; }

    // ========================================
    // SETTERS
    // ========================================

    public function setId($id) { $this->id_Pastoral = intval($id); }
    public function setNome($nome) { $this->nome = trim($nome); }

    public function setDescricao($descricao) {
        $descricao = trim((string) $descricao);
        $this->descricao = $descricao === '' ? null : $descricao;
    }

    public function setEncontros($encontros) {
        $encontros = trim((string) $encontros);
        $this->encontros = $encontros === '' ? null : $encontros;
    }

    public function setIcone($icone) {
        // aceita só nomes de ícone válidos (ex.: bi-book)
        $this->icone = preg_match('/^bi-[a-z0-9-]+$/', (string) $icone) ? $icone : 'bi-people';
    }

    public function setIdCoordenador($id) {
        $this->id_Coordenador = ($id === '' || $id === null) ? null : intval($id);
    }

    public function setAtiva($ativa) { $this->ativa = $ativa ? 1 : 0; }
}
