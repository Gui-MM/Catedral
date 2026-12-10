<?php

// ==========================================================
// REGISTRO NO LIVRO DE SACRAMENTOS
// Batismo (B), Primeira Eucaristia (E), Crisma (C), Matrimônio (M)
// ==========================================================
class Eclesiastico
{
    // ========================================
    // ATRIBUTOS
    // ========================================

    private $id_Eclesiastico;
    private $tipo_Sacramento = 'B';
    private $nome_Fiel;
    private $data_Nascimento;
    private $naturalidade;
    private $nome_Pai;
    private $nome_Mae;
    private $nome_Conjuge;      // só no Matrimônio
    private $padrinho;          // no Matrimônio: 1ª testemunha
    private $madrinha;          // no Matrimônio: 2ª testemunha
    private $pastor_celebrante;
    private $data_Sacramento;
    private $livro;
    private $folha;
    private $termo;
    private $observacoes;
    private $id_Usuario;        // vínculo com o cadastro do fiel (opcional)

    // Campos de texto opcionais: "" vira NULL
    private function opcional($valor) {
        $valor = trim((string) $valor);
        return $valor === '' ? null : $valor;
    }

    // ========================================
    // GETTERS
    // ========================================

    public function getId() { return $this->id_Eclesiastico; }
    public function getTipoSacramento() { return $this->tipo_Sacramento; }
    public function getNomeFiel() { return $this->nome_Fiel; }
    public function getDataNascimento() { return $this->data_Nascimento; }
    public function getNaturalidade() { return $this->naturalidade; }
    public function getNomePai() { return $this->nome_Pai; }
    public function getNomeMae() { return $this->nome_Mae; }
    public function getNomeConjuge() { return $this->nome_Conjuge; }
    public function getPadrinho() { return $this->padrinho; }
    public function getMadrinha() { return $this->madrinha; }
    public function getPastorCelebrante() { return $this->pastor_celebrante; }
    public function getDataSacramento() { return $this->data_Sacramento; }
    public function getLivro() { return $this->livro; }
    public function getFolha() { return $this->folha; }
    public function getTermo() { return $this->termo; }
    public function getObservacoes() { return $this->observacoes; }
    public function getIdUsuario() { return $this->id_Usuario; }

    // ========================================
    // SETTERS
    // ========================================

    public function setId($id) { $this->id_Eclesiastico = intval($id); }

    public function setTipoSacramento($tipo) {
        $this->tipo_Sacramento = in_array($tipo, ['B', 'E', 'C', 'M'], true) ? $tipo : 'B';
    }

    public function setNomeFiel($nome) { $this->nome_Fiel = trim($nome); }
    public function setDataNascimento($data) { $this->data_Nascimento = $this->opcional($data); }
    public function setNaturalidade($v) { $this->naturalidade = $this->opcional($v); }
    public function setNomePai($v) { $this->nome_Pai = $this->opcional($v); }
    public function setNomeMae($v) { $this->nome_Mae = $this->opcional($v); }
    public function setNomeConjuge($v) { $this->nome_Conjuge = $this->opcional($v); }
    public function setPadrinho($v) { $this->padrinho = $this->opcional($v); }
    public function setMadrinha($v) { $this->madrinha = $this->opcional($v); }
    public function setPastorCelebrante($v) { $this->pastor_celebrante = trim($v); }
    public function setDataSacramento($data) { $this->data_Sacramento = trim($data); }
    public function setLivro($v) { $this->livro = trim($v); }
    public function setFolha($v) { $this->folha = trim($v); }
    public function setTermo($v) { $this->termo = trim($v); }
    public function setObservacoes($v) { $this->observacoes = $this->opcional($v); }

    public function setIdUsuario($id) {
        $this->id_Usuario = ($id === '' || $id === null) ? null : intval($id);
    }
}
