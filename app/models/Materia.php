<?php
require_once __DIR__ . '/../connection/Database.php';
class Materia {
    private $conn;
    public function __construct(){
        $db = new Database();
        $this->conn = $db->conectar();
    }

    public function listarPorUsuario($usuario_id) {
        $sql = "SELECT * FROM materias WHERE usuario_id = ? ORDER BY nome ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function criar($usuario_id, $nome, $cor = '#007bff') {
        $sql = "INSERT INTO materias (usuario_id, nome, cor) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iss", $usuario_id, $nome, $cor);
        return $stmt->execute();
    }

    public function excluir($id, $usuario_id) {
        $sql = "DELETE FROM materias WHERE id = ? AND usuario_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $id, $usuario_id);
        return $stmt->execute();
    }
}
?>