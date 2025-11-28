<?php
class Origem {
    private ?int $id;
    private string $nome;

    public function __construct($id = null, $nome = "") {
        $this->id = $id;
        $this->nome = $nome;
    }
    public function getId(): ?int { return $this->id; }
    public function getNome(): string { return $this->nome; }
    public function setNome($n) { $this->nome = $n; }
}
