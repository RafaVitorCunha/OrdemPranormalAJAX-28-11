<?php
class Personagem {
  private ?int $id;
  private string $nome;
  private int $idade;
  private int $nex;
  private int $classe_id;
  private int $origem_id;
  private string $historia;

  public function __construct($data = []) {
    $this->id = $data['id'] ?? null;
    $this->nome = $data['nome'] ?? "";
    $this->idade = isset($data['idade']) ? (int)$data['idade'] : 0;
    $this->nex = isset($data['nex']) ? (int)$data['nex'] : 0;
    $this->classe_id = isset($data['classe_id']) ? (int)$data['classe_id'] : 0;
    $this->origem_id = isset($data['origem_id']) ? (int)$data['origem_id'] : 0;
    $this->historia = $data['historia'] ?? "";
  }

  public function getId(): ?int { return $this->id; }
  public function getNome(): string { return $this->nome; }
  public function getIdade(): int { return $this->idade; }
  public function getNex(): int { return $this->nex; }
  public function getClasseId(): int { return $this->classe_id; }
  public function getOrigemId(): int { return $this->origem_id; }
  public function getHistoria(): string { return $this->historia; }
}
