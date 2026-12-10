<?php

class Usuario
{
    // ========================================
    // ATRIBUTOS
    // ========================================

    private $id_Usuario;
    private $nome;
    private $CPF;
    private $data_Nascimento;
    private $email;
    private $telefone;
    private $id_Endereco;      // pode ser nulo (nem todo usuário tem endereço cadastrado)
    private $estado_Civil;
    private $sexo;
    private $tipo_Usuario;     // A = administrador, N = fiel
    private $senha;            // sempre o HASH (password_hash), nunca a senha pura
    private $dizimista = 0;
    private $consentimento_LGPD = 0;
    // Os sacramentos (batismo, crisma...) agora ficam no livro de
    // sacramentos (tabela eclesiastico), ligados pelo id_Usuario.

    // ========================================
    // GETTERS
    // ========================================

    public function getId() {
        return $this->id_Usuario;
    }

    public function getNome() {
        return $this->nome;
    }

    public function getCPF() {
        return $this->CPF;
    }

    public function getDataNascimento() {
        return $this->data_Nascimento;
    }

    public function getEmail() {
        return $this->email;
    }

    public function getTelefone() {
        return $this->telefone;
    }

    public function getIdEndereco() {
        return $this->id_Endereco;
    }

    public function getEstadoCivil() {
        return $this->estado_Civil;
    }

    public function getSexo() {
        return $this->sexo;
    }

    public function getTipoUsuario() {
        return $this->tipo_Usuario;
    }

    public function getSenha() {
        return $this->senha;
    }

    public function getDizimista() {
        return $this->dizimista;
    }

    public function getConsentimentoLGPD() {
        return $this->consentimento_LGPD;
    }

    // ========================================
    // SETTERS
    // ========================================

    public function setId($id) {
        $this->id_Usuario = intval($id);
    }

    public function setNome($nome) {
        $this->nome = trim($nome);
    }

    public function setCPF($cpf) {
        // mantém apenas números (ex: 111.222.333-44 -> 11122233344)
        $this->CPF = preg_replace('/[^0-9]/', '', $cpf);
    }

    public function setDataNascimento($data_Nascimento) {
        $this->data_Nascimento = trim((string) $data_Nascimento);
    }

    public function setEmail($email) {
        $this->email = trim($email);
    }

    public function setTelefone($telefone) {
        $telefone = trim((string) $telefone);
        $this->telefone = $telefone === '' ? null : $telefone;
    }

    public function setIdEndereco($id_Endereco) {
        // campo opcional: string vazia vira NULL
        $this->id_Endereco = ($id_Endereco === '' || $id_Endereco === null) ? null : intval($id_Endereco);
    }

    public function setEstadoCivil($estado_Civil) {
        $this->estado_Civil = trim($estado_Civil);
    }

    public function setSexo($sexo) {
        $this->sexo = trim($sexo);
    }

    public function setTipoUsuario($tipo_Usuario) {
        $this->tipo_Usuario = trim($tipo_Usuario);
    }

    public function setSenha($senha) {
        $this->senha = trim($senha);
    }

    public function setDizimista($valor) {
        $this->dizimista = $valor ? 1 : 0;
    }

    public function setConsentimentoLGPD($valor) {
        $this->consentimento_LGPD = $valor ? 1 : 0;
    }
}
