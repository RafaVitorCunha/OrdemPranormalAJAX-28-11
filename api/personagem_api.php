<?php
require_once __DIR__ . "/../util/Connection.php";
require_once __DIR__ . "/../dao/PersonagemDAO.php";

header("Content-Type: application/json; charset=utf-8");

$conn = Connection::getConn();
$dao = new PersonagemDAO($conn);

$acao = $_GET['acao'] ?? '';

if ($acao === 'listar') {
    echo json_encode($dao->listar());
    exit;
}

if ($acao === 'imagem') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if (!$id) { http_response_code(400); echo json_encode(["erro" => "id inválido"]); exit; }

    $p = $dao->buscarPorId($id);
    if (!$p) { http_response_code(404); echo json_encode(["erro" => "personagem não encontrado"]); exit; }

    // checa jpg ou png
    $imgFileJpg = __DIR__ . "/../arquivos/" . $p['id'] . ".jpg";
    $imgFilePng = __DIR__ . "/../arquivos/" . $p['id'] . ".png";

    if (file_exists($imgFileJpg)) {
        $img = "arquivos/" . $p['id'] . ".jpg";
    } else if (file_exists($imgFilePng)) {
        $img = "arquivos/" . $p['id'] . ".png";
    } else {
        $img = "arquivos/placeholder.png"; // novo placeholder
    }

    // sugestão
    $slugClasse = preg_replace('/[^a-z0-9]+/i', '_', strtolower($p['classe'] ?? ''));
    $slugOrigem = preg_replace('/[^a-z0-9]+/i', '_', strtolower($p['origem'] ?? ''));
    $sugestFileJpg = __DIR__ . "/../arquivos/sugestoes/" . $slugClasse . "_" . $slugOrigem . ".jpg";
    $sugestFilePng = __DIR__ . "/../arquivos/sugestoes/" . $slugClasse . "_" . $slugOrigem . ".png";

    if (file_exists($sugestFileJpg)) {
        $sugest = "arquivos/sugestoes/" . basename($sugestFileJpg);
    } else if (file_exists($sugestFilePng)) {
        $sugest = "arquivos/sugestoes/" . basename($sugestFilePng);
    } else {
        $sugest = "arquivos/sugestao_default.jpg";
    }

    echo json_encode([
        "imagem" => $img,
        "sugestao" => $sugest
    ]);
    exit;
}

http_response_code(400);
echo json_encode(["erro" => "ação inválida"]);
