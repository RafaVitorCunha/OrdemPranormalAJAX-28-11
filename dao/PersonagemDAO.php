<?php
class PersonagemDAO {
    private $conn;
    public function __construct($conn) { $this->conn = $conn; }

    public function listar() {
        $sql = "SELECT p.*, c.nome AS classe, o.nome AS origem
                FROM personagem p
                JOIN classe c ON p.classe_id = c.id
                JOIN origem o ON p.origem_id = o.id
                ORDER BY p.nome";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function inserir($data) {
        $sql = "INSERT INTO personagem (nome, idade, nex, classe_id, origem_id, historia)
                VALUES (:nome, :idade, :nex, :classe_id, :origem_id, :historia)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(":nome", $data['nome']);
        $stmt->bindValue(":idade", (int)$data['idade'], PDO::PARAM_INT);
        $stmt->bindValue(":nex", (int)$data['nex'], PDO::PARAM_INT);
        $stmt->bindValue(":classe_id", (int)$data['classe_id'], PDO::PARAM_INT);
        $stmt->bindValue(":origem_id", (int)$data['origem_id'], PDO::PARAM_INT);
        $stmt->bindValue(":historia", $data['historia']);
        $stmt->execute();
        return (int)$this->conn->lastInsertId();
    }

    public function atualizar($data) {
        $sql = "UPDATE personagem SET nome = :nome, idade = :idade, nex = :nex,
                classe_id = :classe_id, origem_id = :origem_id, historia = :historia
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(":nome", $data['nome']);
        $stmt->bindValue(":idade", (int)$data['idade'], PDO::PARAM_INT);
        $stmt->bindValue(":nex", (int)$data['nex'], PDO::PARAM_INT);
        $stmt->bindValue(":classe_id", (int)$data['classe_id'], PDO::PARAM_INT);
        $stmt->bindValue(":origem_id", (int)$data['origem_id'], PDO::PARAM_INT);
        $stmt->bindValue(":historia", $data['historia']);
        $stmt->bindValue(":id", (int)$data['id'], PDO::PARAM_INT);
        $stmt->execute();
    }

    public function buscarPorId($id) {
        $sql = "SELECT p.*, c.nome AS classe, o.nome AS origem
                FROM personagem p
                JOIN classe c ON p.classe_id = c.id
                JOIN origem o ON p.origem_id = o.id
                WHERE p.id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(":id", (int)$id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function excluir($id) {
        $sql = "DELETE FROM personagem WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(":id", (int)$id, PDO::PARAM_INT);
        $stmt->execute();
    }
}
