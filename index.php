<?php
require_once __DIR__ . '/util/Connection.php';

$rota = $_GET['rota'] ?? 'personagem';
$acao = $_GET['acao'] ?? 'listar';

switch ($rota) {
    case 'classe':
        require_once __DIR__ . '/controller/ClasseController.php';
        $c = new ClasseController();
        break;
    case 'origem':
        require_once __DIR__ . '/controller/OrigemController.php';
        $c = new OrigemController();
        break;
    case 'personagem':
    default:
        require_once __DIR__ . '/controller/PersonagemController.php';
        $c = new PersonagemController();
        break;
}

if (!method_exists($c, $acao)) { $acao = 'listar'; }
$c->$acao();
