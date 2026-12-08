<?php
// 03 - MVC - S2_R1_AT1 
declare(strict_types=1);

namespace App\Models;

use App\models\Chamado;
use Config\Database;
use PDO;
use PDOException;

abstract class BaseModel{
    protected PDO $pdo;
    protected string $tabela;

    public function __construct()
    {
        $this->pdo = Database::getConexao();
    }

    //Buscar chamado por ID
    public function buscarPorId(int|string $id): ?array{
        $sql = "SELECT * FROM {$this->tabela} WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id',$id,PDO::PARAM_STR);
        $stmt->execute();
        $resultado = $stmt->fetch();
        return $resultado ?: null;
    }

    public function excluir(int $id){
        $sql = "DELETE FROM {$this->tabela} WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id',$id,PDO::PARAM_INT);

        return $stmt->execute();
    }
}


?>