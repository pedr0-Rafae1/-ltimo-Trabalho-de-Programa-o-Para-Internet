<?php
require_once __DIR__ . '/../models/usuario.php';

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
                    $erro = "E-mail ou senha inválidos";
                }
            }
        }

        require __DIR__ . '/../views/login.php';
    }

    public function cadastrar() {
        $erro = "";

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome           = trim($_POST['nome'] ?? '');
            $email          = trim($_POST['email'] ?? '');
            $senha          = $_POST['senha'] ?? '';
            $confirmarSenha = $_POST['confirmar_senha'] ?? '';

            if (empty($nome) || empty($email) || empty($senha)) {
                $erro = "Preencha todos os campos obrigatórios.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erro = "Digite um e-mail válido.";
            } elseif (strlen($senha) < 6) {
                $erro = "A senha deve ter pelo menos 6 caracteres.";
            } elseif ($senha !== $confirmarSenha) {
                $erro = "As senhas não coincidem.";
            } else {
                $usuarioModel = new Usuario();

                if ($usuarioModel->emailExiste($email)) {
                    $erro = "Este e-mail já está cadastrado.";
                } elseif ($usuarioModel->cadastrar($nome, $email, $senha)) {
                    header("Location: index.php?action=login&cadastrado=1");
                    exit();
                } else {
                    $erro = "Erro ao cadastrar usuário. Tente novamente.";
                }
            }
        }

        require __DIR__ . '/../views/cadastro.php';
    }

    public function logout() {
        session_destroy();
        header("Location: index.php?action=login");
        exit();
    }

    public function protegerPagina() {
        if (!isset($_SESSION['id'])) {
            die("Você não pode acessar esta página porque não está logado.<p><a href=\"Index.php?action=login\">Entrar</a></p>");
        }
    }
}