<?php
require_once __DIR__ . '/../connection/Database.php';
class Topico {
    private $conn;
    public function __construct(){
        $db = new Database();
        $this->conn = $db->conectar();
    }
    public function listarPorUsuario($usuario_id, $materia_id = null) {
        if ($materia_id) {
            $sql = "SELECT t.*, m.nome AS materia_nome, m.cor AS materia_cor FROM topicos t INNER JOIN materias m ON t.materia_id = m.id WHERE t.usuario_id = ? AND t.materia_id = ? ORDER BY t.status ASC, t.proxima_revisao ASC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ii", $usuario_id, $materia_id);
        } else {
            $sql = "SELECT t.*, m.nome AS materia_nome, m.cor AS materia_cor FROM topicos t INNER JOIN materias m ON t.materia_id = m.id WHERE t.usuario_id = ? ORDER BY t.status ASC, t.proxima_revisao ASC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $usuario_id);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function criar($usuario_id, $materia_id, $titulo, $anotacoes, $data_estudo) {
        $proxima_revisao = date('Y-m-d', strtotime($data_estudo . ' +1 day'));

        $sql = "INSERT INTO topicos (usuario_id, materia_id, titulo, anotacoes, data_estudo, proxima_revisao, ciclo, status) VALUES (?, ?, ?, ?, ?, ?, 1, 'pendente')";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iissss", $usuario_id, $materia_id, $titulo, $anotacoes, $data_estudo, $proxima_revisao);
        return $stmt->execute();
    }

    public function concluirEtapa($id, $usuario_id) {
        $sqlBusca = "SELECT ciclo FROM topicos WHERE id = ? AND usuario_id = ?";
        $stmtBusca = $this->conn->prepare($sqlBusca);
        $stmtBusca->bind_param("ii", $id, $usuario_id);
        $stmtBusca->execute();
        $topico = $stmtBusca->get_result()->fetch_assoc();

        if (!$topico) return false;

        $cicloAtual = (int)$topico['ciclo'];
        $hoje = date('Y-m-d');

        switch ($cicloAtual) {
            case 1:  $dias = 7;  $novoCiclo = 2; $status = 'pendente';  break;
            case 2:  $dias = 15; $novoCiclo = 3; $status = 'pendente';  break;
            case 3:  $dias = 30; $novoCiclo = 4; $status = 'pendente';  break;
            default: $dias = 0;  $novoCiclo = 5; $status = 'concluida'; break;
        }

        $novaData = ($status === 'concluida') 
            ? $hoje 
            : date('Y-m-d', strtotime($hoje . " +{$dias} days"));

        $sqlUpdate = "UPDATE topicos SET ciclo = ?, proxima_revisao = ?, status = ? WHERE id = ? AND usuario_id = ?";
        $stmtUpdate = $this->conn->prepare($sqlUpdate);
        $stmtUpdate->bind_param("issii", $novoCiclo, $novaData, $status, $id, $usuario_id);
        
        return $stmtUpdate->execute();
    }

    public function excluir($id, $usuario_id) {
        $sql = "DELETE FROM topicos WHERE id = ? AND usuario_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $id, $usuario_id);
        return $stmt->execute();
    }
}