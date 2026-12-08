<?php 
// 03 - MVC - S2_R1_AT1
declare(strict_types=1);

namespace App\Models;

use App\Models\BaseModel;
use Config\Database;
use PDO;

class Tecnico extends BaseModel{

    protected string $tabela = 'tecnicos';

    //Buscar todos os chamado
    public function listarTodos(): array{
        $sql = "SELECT * FROM tecnicos ORDER BY id DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    //Buscar chamado por ID

    public function listarPorStatus(string $status): array{
        $sql = "SELECT * FROM tecnicos WHERE status = :status ORDER BY id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(":status",$status,PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    //Criar chamado
    public function criar(string $nome, string $especialidade, string $prioridade = 'Media'):bool{
        $sql = "INSERT INTO tecnicos(nome,especialidade) VALUES(:nome,:especialidade)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':nome',$nome,PDO::PARAM_STR);
        $stmt->bindParam(':especialidade',$especialidade,PDO::PARAM_STR);

        return $stmt->execute();
    }

    //Atualizar chamado
    public function atualizar(string $id, string $titulo, string $descricao, string $prioridade = 'Media'):bool{
        $sql = "UPDATE tecnicos SET titulo = :titulo, descricao = :descricao, prioridade = :prioridade, status = :status WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id',$id,PDO::PARAM_INT);
        $stmt->bindParam(':titulo',$titulo,PDO::PARAM_STR);
        $stmt->bindParam(':descricao',$descricao,PDO::PARAM_STR);
        $stmt->bindParam(':prioridade',$prioridade,PDO::PARAM_STR);
        $stmt->bindParam(':status',$status,PDO::PARAM_STR);

        return $stmt->execute();
    }

    
}

?>