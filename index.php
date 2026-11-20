<?php
require_once __DIR__ . '/Controller/revisaoController.php';
require_once 'controllers/LoginController.php';
$revisaoController = new revisaoController();
// Por enquanto abre direto em 'revisoes'. Quando juntar o login, mude 'revisoes' para 'login'
$rota = $_GET['rota'] ?? 'revisoes';

switch ($rota) {

    case 'revisoes':
        (new RevisaoController($db))->index();
        break;

    case 'materias_salvar':
        (new RevisaoController($db))->salvarMateria();
        break;

    case 'materias_excluir':
        (new RevisaoController($db))->excluirMateria();
        break;

    case 'topicos_criar':
        (new RevisaoController($db))->criarTopico();
        break;

    case 'topicos_salvar':
        (new RevisaoController($db))->salvarTopico();
        break;

    case 'topicos_revisar':
        (new RevisaoController($db))->revisarTopico();
        break;

    case 'topicos_excluir':
        (new RevisaoController($db))->excluirTopico();
        break;

    case 'login':
        (new LoginController($db))->index();
        break;

    case 'logout':
        (new LoginController($db))->logout();
        break;

    default:
        (new RevisaoController($db))->index();
        break;
}