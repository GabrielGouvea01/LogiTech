<?php 
declare(strict_types=1);

namespace App\Models;

use App\Models\BaseModel;
use Config\Database;
use PDO;

class Chamado extends BaseModel{
    // 03 - MVC - S3_R1_AT1
    protected string $tabela = 'chamados';

    //Buscar todos os chamado
    // 03 - MVC - S2_R1_AT1
      public function listarTodos(): array{
        $sql = "SELECT c.id, c.titulo, c.descricao, c.prioridade, c.status, c.criado_em, 
        t.nome AS tecnico_nome 
        FROM chamados AS c 
        LEFT JOIN tecnicos AS t ON c.tecnico_id = t.id 
        ORDER BY c.id ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }


    //Criar chamado
    public function criar(string $titulo, string $descricao, string $prioridade = 'Media'):bool{
        $sql = "INSERT INTO chamados(titulo,descricao,prioridade) VALUES(:titulo,:descricao,:prioridade)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':titulo',$titulo,PDO::PARAM_STR);
        $stmt->bindParam(':descricao',$descricao,PDO::PARAM_STR);
        $stmt->bindParam(':prioridade',$prioridade,PDO::PARAM_STR);

        return $stmt->execute();
    }
    
    // 03 - MVC - S3_R1_AT1
    //Atualizar chamado
    public function atualizar(int $id, string $titulo, string $descricao, string $prioridade = 'Media', string $status = 'Aberto'): bool{
        $sql = "UPDATE chamados SET titulo = :titulo, descricao = :descricao, prioridade = :prioridade, status = :status WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id',$id,PDO::PARAM_INT);
        $stmt->bindParam(':titulo',$titulo,PDO::PARAM_STR);
        $stmt->bindParam(':descricao',$descricao,PDO::PARAM_STR);
        $stmt->bindParam(':prioridade',$prioridade,PDO::PARAM_STR);
        $stmt->bindParam(':status',$status,PDO::PARAM_STR);

        return $stmt->execute();
    }


    // 03 - MVC - S2_R1_AT1
    public function listarPorStatus(string $status): array{
        $sql = "SELECT * FROM chamados WHERE status = :status ORDER BY id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(":status",$status,PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}

?>