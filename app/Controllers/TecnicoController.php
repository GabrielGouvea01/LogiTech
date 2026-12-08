<?php 
declare(strict_types=1);

namespace App\Controllers;

use App\models\Tecnico;

// 03 - MVC - S2_R1_AT1
class TecnicoController{
    public function index():void{
        $tecnicoModel = new Tecnico();
        $tecnico = $tecnicoModel->listarTodos();
        header('Content-Type: application;json; charset=utf-8');
        echo json_encode($tecnico,JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    // 03 - MVC - S2_R1_AT1
    public function perfil(string $id):void{
        $tecnicoModel = new Tecnico();
        $tecnico = $tecnicoModel->buscarPorId($id);
        
        header('Content-Type: application;json; charset=utf-8');
        echo json_encode($tecnico,JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}

?>