<?php
require_once __DIR__ . "/../dao/PersonagemDAO.php";

class PersonagemService {
    private $dao;
    public function __construct($conn) { $this->dao = new PersonagemDAO($conn); }

    public function listar() { return $this->dao->listar(); }
    public function inserir($data) { return $this->dao->inserir($data); }
    public function atualizar($data) { $this->dao->atualizar($data); }
    public function buscarPorId($id) { return $this->dao->buscarPorId($id); }
    public function excluir($id) { $this->dao->excluir($id); }
}
