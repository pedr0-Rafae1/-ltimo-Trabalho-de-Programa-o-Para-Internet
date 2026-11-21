<?php
require_once __DIR__ . '/../models/materia.php';
require_once __DIR__ . '/../models/topico.php';

class RevisaoController {
    private $materiaModel;
    private $topicoModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $this->materiaModel = new Materia();
        $this->topicoModel  = new Topico();
    }

    public function assunto() {
        $usuario_id = $_SESSION['id'];
        $materia_filtro = filter_input(INPUT_GET, 'materia_id', FILTER_VALIDATE_INT);

        $materias = $this->materiaModel->listarPorUsuario($usuario_id);
        $topicos  = $this->topicoModel->listarPorUsuario($usuario_id, $materia_filtro);

        require_once __DIR__ . '/../views/revisao/assunto.php';
    }

    public function salvarMateria() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome = trim($_POST['nome'] ?? '');
            $cor  = $_POST['cor'] ?? '#007bff';

            if (!empty($nome)) {
                $this->materiaModel->criar($_SESSION['id'], $nome, $cor);
            }
        }
        header('Location: index.php?action=revisoes');
        exit;
    }

    public function excluirMateria() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $this->materiaModel->excluir($id, $_SESSION['id']);
        }
        header('Location: index.php?action=revisoes');
        exit;
    }

    public function criarTopico() {
        $materias = $this->materiaModel->listarPorUsuario($_SESSION['id']);
        require_once __DIR__ . '/../views/revisao/criar.php';
    }

    public function salvarTopico() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario_id  = $_SESSION['id'];
            $materia_id  = filter_input(INPUT_POST, 'materia_id', FILTER_VALIDATE_INT);
            $titulo      = trim($_POST['titulo'] ?? '');
            $anotacoes   = trim($_POST['anotacoes'] ?? '');
            $data_estudo = $_POST['data_estudo'] ?? date('Y-m-d');

            if ($materia_id && !empty($titulo)) {
                $this->topicoModel->criar($usuario_id, $materia_id, $titulo, $anotacoes, $data_estudo);
            }
        }
        header('Location: index.php?action=revisoes');
        exit;
    }

    public function revisarTopico() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $this->topicoModel->concluirEtapa($id, $_SESSION['id']);
        }
        header('Location: index.php?action=revisoes');
        exit;
    }

    public function excluirTopico() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $this->topicoModel->excluir($id, $_SESSION['id']);
        }
        header('Location: index.php?action=revisoes');
        exit;
    }
}