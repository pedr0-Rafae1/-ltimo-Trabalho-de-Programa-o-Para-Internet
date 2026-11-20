<?php
require_once __DIR__ . '/app/controllers/LoginController.php';
require_once __DIR__ . '/app/controllers/RevisaoController.php';

$usuarioController = new UsuarioController();
$revisaoController = new RevisaoController();

$action = $_GET['action'] ?? 'login';

switch ($action) {
    
    case 'login':
        $usuarioController->login();
        break;
    case 'cadastrar':
        $usuarioController->cadastrar();
        break;
    case 'logout':
        $usuarioController->logout();
        break; 
    case 'revisoes':
        $usuarioController->protegerPagina();
        $revisaoController->index();
        break;
    case 'materias_salvar':
        $usuarioController->protegerPagina();
        $revisaoController->salvarMateria();
        break;
    case 'materias_excluir':
        $usuarioController->protegerPagina();
        $revisaoController->excluirMateria();
        break;
    case 'topicos_criar':
        $usuarioController->protegerPagina();
        $revisaoController->criarTopico();
        break;
    case 'topicos_salvar':
        $usuarioController->protegerPagina();
        $revisaoController->salvarTopico();
        break;
    case 'topicos_revisar':
        $usuarioController->protegerPagina();
        $revisaoController->revisarTopico();
        break;
    case 'topicos_excluir':
        $usuarioController->protegerPagina();
        $revisaoController->excluirTopico();
        break;

    default:
        $usuarioController->login();
        break;
}