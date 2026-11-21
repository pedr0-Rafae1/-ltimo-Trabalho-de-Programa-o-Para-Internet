<?php
require_once __DIR__ . '/app/controllers/loginController.php';
require_once __DIR__ . '/app/controllers/revisaoController.php';

$usuarioController = new UsuarioController();
$revisaoController = new RevisaoController();

$action = $_GET['action'] ?? 'login';

switch ($action) {
    
    case 'login':
        $usuarioController->login();
        break;
    case 'cadastro':
        $usuarioController->cadastrar();
        break;
    case 'logout':
        $usuarioController->logout();
        break; 
    case 'revisoes':
        $usuarioController->protegerPagina();
        $revisaoController->assunto();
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