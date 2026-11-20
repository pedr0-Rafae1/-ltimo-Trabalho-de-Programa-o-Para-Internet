<?php
require_once __DIR__ . '/../connection/Database.php';

class Usuario {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->conectar();
    }

    public function buscarPorEmailESenha($email, $senha) {
        $sql = "SELECT id, nome, email, senha FROM usuarios WHERE email = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $usuario = $stmt->get_result()->fetch_assoc();

        if ($usuario && (password_verify($senha, $usuario['senha']) || $senha === $usuario['senha'])) {
            return $usuario;
        }

        return false;
    }
}