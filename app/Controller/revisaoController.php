<?php
require_once __DIR__ . '/../model/materia.php';
require_once __DIR__ . '/../model/topico.php';

class RevisaoController {
    private $materiaModel;
    private $topicoModel;

    public function __construct($db) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->verificarAutenticacao();
        
        $this->materiaModel = new Materia($db);
        $this->topicoModel  = new Topico($db);
    }

    private function verificarAutenticacao() {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: index.php?rota=login');
            exit;
        }
    }

    public function index() {
        $usuario_id = $_SESSION['usuario_id'];
        $materia_filtro = filter_input(INPUT_GET, 'materia_id', FILTER_VALIDATE_INT);

        $materias = $this->materiaModel->listarPorUsuario($usuario_id);
        $topicos  = $this->topicoModel->listarPorUsuario($usuario_id, $materia_filtro);

        require_once __DIR__ . '/../views/revisoes/index.php';
    }

    public function salvarMateria() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome = trim($_POST['nome'] ?? '');
            $cor  = $_POST['cor'] ?? '#007bff';

            if (!empty($nome)) {
                $this->materiaModel->criar($_SESSION['usuario_id'], $nome, $cor);
            }
        }
        header('Location: index.php?rota=revisoes');
        exit;
    }

    public function excluirMateria() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $this->materiaModel->excluir($id, $_SESSION['usuario_id']);
        }
        header('Location: index.php?rota=revisoes');
        exit;
    }

    public function criarTopico() {
        $materias = $this->materiaModel->listarPorUsuario($_SESSION['usuario_id']);
        require_once __DIR__ . '/../views/revisoes/criar.php';
    }

    public function salvarTopico() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario_id  = $_SESSION['usuario_id'];
            $materia_id  = filter_input(INPUT_POST, 'materia_id', FILTER_VALIDATE_INT);
            $titulo      = trim($_POST['titulo'] ?? '');
            $anotacoes   = trim($_POST['anotacoes'] ?? '');
            $data_estudo = $_POST['data_estudo'] ?? date('Y-m-d');

            if ($materia_id && !empty($titulo)) {
                $this->topicoModel->criar($usuario_id, $materia_id, $titulo, $anotacoes, $data_estudo);
            }
        }
        header('Location: index.php?rota=revisoes');
        exit;
    }

    public function revisarTopico() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $this->topicoModel->concluirEtapa($id, $_SESSION['usuario_id']);
        }
        header('Location: index.php?rota=revisoes');
        exit;
    }

    public function excluirTopico() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $this->topicoModel->excluir($id, $_SESSION['usuario_id']);
        }
        header('Location: index.php?rota=revisoes');
        exit;
    }
}