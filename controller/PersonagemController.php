<?php
require_once __DIR__ . "/../service/PersonagemService.php";
require_once __DIR__ . "/../dao/ClasseDAO.php";
require_once __DIR__ . "/../dao/OrigemDAO.php";
require_once __DIR__ . "/../util/Connection.php";

class PersonagemController {
    private $service;
    private $classeDao;
    private $origemDao;

    public function __construct() {
        $conn = Connection::getConn();
        $this->service = new PersonagemService($conn);
        $this->classeDao = new ClasseDAO($conn);
        $this->origemDao = new OrigemDAO($conn);
    }

    public function listar() {
        // Apenas carrega a view; a lista vem via AJAX
        include __DIR__ . "/../view/personagens/listar.php";
    }

    public function inserir() {
        $classes = $this->classeDao->listar();
        $origens = $this->origemDao->listar();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            $erro = "";

            if (empty(trim($data['nome'] ?? ""))) {
                $erro = "O nome é obrigatório.";
            } else if (empty($data['idade']) || !is_numeric($data['idade'])) {
                $erro = "A idade deve ser um número válido.";
            } else if ($data['idade'] < 0 || $data['idade'] > 1000) {
                $erro = "A idade deve estar entre 0 e 1000.";
            } else if (empty($data['nex']) || !is_numeric($data['nex'])) {
                $erro = "O NEX deve ser um número válido.";
            } else if ($data['nex'] < 0 || $data['nex'] > 100) {
                $erro = "O NEX deve estar entre 0 e 100.";
            } else if (empty($data['classe_id'])) {
                $erro = "Selecione uma classe.";
            } else if (empty($data['origem_id'])) {
                $erro = "Selecione uma origem.";
            } else if (empty(trim($data['historia'] ?? ""))) {
                $erro = "A história é obrigatória.";
            }

            if ($erro === "") {
                $novoId = $this->service->inserir($data);

                if (!empty($_FILES['imagem']['tmp_name'])) {
                    $ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg','jpeg','png'])) {
                        $destDir = __DIR__ . "/../arquivos";
                        if (!is_dir($destDir)) { @mkdir($destDir, 0777, true); }
                        $dest = $destDir . "/" . $novoId . "." . $ext;
                        move_uploaded_file($_FILES['imagem']['tmp_name'], $dest);
                    }
                }

                header("Location: index.php?rota=personagem&acao=listar");
                exit;
            }
        }

        include __DIR__ . "/../view/personagens/inserir.php";
    }

    public function alterar() {
        $classes = $this->classeDao->listar();
        $origens = $this->origemDao->listar();
        $id = $_GET['id'] ?? null;
        if (!$id) { header("Location: index.php?rota=personagem&acao=listar"); exit; }

        $personagem = $this->service->buscarPorId($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            $erro = "";

            if (empty(trim($data['nome'] ?? ""))) {
                $erro = "O nome é obrigatório.";
            } else if (empty($data['idade']) || !is_numeric($data['idade'])) {
                $erro = "A idade deve ser um número válido.";
            } else if ($data['idade'] < 0 || $data['idade'] > 1000) {
                $erro = "A idade deve estar entre 0 e 1000.";
            } else if (empty($data['nex']) || !is_numeric($data['nex'])) {
                $erro = "O NEX deve ser um número válido.";
            } else if ($data['nex'] < 0 || $data['nex'] > 100) {
                $erro = "O NEX deve estar entre 0 e 100.";
            } else if (empty($data['classe_id'])) {
                $erro = "Selecione uma classe.";
            } else if (empty($data['origem_id'])) {
                $erro = "Selecione uma origem.";
            } else if (empty(trim($data['historia'] ?? ""))) {
                $erro = "A história é obrigatória.";
            }

            if ($erro === "") {
                $data['id'] = (int)$id;
                $this->service->atualizar($data);

                if (!empty($_FILES['imagem']['tmp_name'])) {
                    $ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg','png'])) {
                        $destDir = __DIR__ . "/../arquivos";
                        if (!is_dir($destDir)) { @mkdir($destDir, 0777, true); }
                        $dest = $destDir . "/" . $id . "." . $ext;
                        move_uploaded_file($_FILES['imagem']['tmp_name'], $dest);
                    }
                }

                header("Location: index.php?rota=personagem&acao=listar");
                exit;
            }
        }

        include __DIR__ . "/../view/personagens/alterar.php";
    }

    public function excluir() {
        $id = $_GET['id'] ?? null;
        if (!$id) { header("Location: index.php?rota=personagem&acao=listar"); exit; }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->service->excluir((int)$_POST['id']);
            header("Location: index.php?rota=personagem&acao=listar");
            exit;
        }

        $personagem = $this->service->buscarPorId($id);
        include __DIR__ . "/../view/personagens/excluir.php";
    }
}