<?php
require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController {

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function login() {
        $erro = "";

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $senha = trim($_POST['senha'] ?? '');

            if (empty($email)) {
                $erro = "Preencha seu email";
            } elseif (empty($senha)) {
                $erro = "Preencha sua senha";
            } else {
                $usuarioModel = new Usuario();
                $usuario = $usuarioModel->buscarPorEmailESenha($email, $senha);

                if ($usuario) {
                    $_SESSION['id'] = $usuario['id'];
                    $_SESSION['nome'] = $usuario['nome'];

                    header("Location: index.php?action=revisoes");
                    exit();
                } else {
                    $erro = "Falha ao logar";
                }
            }
        }

        require __DIR__ . '/../views/login.php';
    }

    public function logout() {
        session_destroy();
        header("Location: index.php?action=login");
        exit();
    }

    public function protegerPagina() {
        if (!isset($_SESSION['id'])) {
            die("Você não pode acessar esta página porque não está logado.<p><a href=\"index.php?action=login\">Entrar</a></p>");
        }
    }
}