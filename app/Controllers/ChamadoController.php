<?php 
declare(strict_types=1);

namespace App\Controllers;

use App\controller\BaseController;
use App\models\Chamado;

class ChamadoController extends BaseController{
    private Chamado $chamadoModel;

    public function __construct(){
        $this->chamadoModel = new Chamado();
    }

    // 03 - MVC - S3_R1_AT1
    private function validarDadosChamado(string $titulo, string $descricao, string $prioridade): array{
        $erros = [];

        if ($titulo === '') {
            $erros[] = 'O título é obrigatório.';
        }
        if ($descricao === '') {
            $erros[] = 'A descrição é obrigatória.';
        }
        if (!in_array($prioridade, ['Baixa', 'Media', 'Alta'], true)) {
            $erros[] = 'Prioridade informada é inválida.';
        }

        return $erros;
    }

    public function index(): void{
        echo "<h2> LogiTech Sistemas - listagem de Chamados</h2>";
        echo "<p> Rota padrão adicionada com sucesso!</p>";
    }

    public function listar(): void{
        $chamadoModel = new Chamado();
        $lista = $chamadoModel->listarTodos();

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    // 03 - MVC - S3_R1_AT1
    public function criar(): void{
        echo "<h2>LogiTech Sistemas - Formularios de Novo Chamado<h2>";
    }

    // 03 - MVC - S3_R1_AT1
    public function editar(string $id = '0'): void{
        $idInt = (int) $id;
        $chamado = $this->chamadoModel->buscarPorId($idInt);
        
        if (!$chamado) {
            $_SESSION['flash_mensagem'] = 'Chamado técnico não encontrado.';
            $this->redirecionar('?url=chamado/index');
        }

        $erros = $_SESSION['flash_erros'] ?? [];
        unset($_SESSION['flash_erros']);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'tituloPagina' => "Editar Chamado #{$idInt}",
            'chamado' => $chamado,
            'erros' => $erros
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    // 03 - MVC - S3_R1_AT1
    public function atualizar(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método HTTP não permitido');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {
            $_SESSION['flash_mensagem'] = 'ID de chamado inválido';
            $this->redirecionar('?url=chamado/index');
        }

        $chamadoAtual = $this->chamadoModel->buscarPorId($id);
        if ($chamadoAtual === null) {
            $_SESSION['flash_mensagem'] = "Chamado #{$id} não encontrado";
            $this->redirecionar('?url=chamado/index');
        }

        $titulo = trim((string) ($_POST['titulo'] ?? ''));
        $descricao = trim((string) ($_POST['descricao'] ?? ''));
        $prioridade = trim((string) ($_POST['prioridade'] ?? 'Media'));
        $status = trim((string) ($_POST['status'] ?? 'Aberto'));

        if ($chamadoAtual['status'] === 'Concluido' && $prioridade !== $chamadoAtual['prioridade']) {
            $_SESSION['flash_erros'] = ['Alerta: Um chamado com status Concluído não pode ter sua prioridade alterada.'];
            $this->redirecionar("?url=chamado/editar/{$id}");
        }

        $erros = $this->validarDadosChamado($titulo, $descricao, $prioridade);
        if (!empty($erros)) {
            $_SESSION['flash_erros'] = $erros;
            $this->redirecionar("?url=chamado/editar/{$id}");
        }

        $this->chamadoModel->atualizar($id, $titulo, $descricao, $prioridade, $status);
        $_SESSION['flash_mensagem'] = "Chamado #{$id} atualizado com sucesso";
        $this->redirecionar('?url=chamado/index');
    }
    
    // 03 - MVC - S3_R1_AT1
    public function excluir(): void{
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método HTTP não permitido');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {
            $_SESSION['flash_mensagem'] = 'ID de chamado inválido';
            $this->redirecionar('?url=chamado/index');
        }

        $chamado = $this->chamadoModel->buscarPorId($id);
        if ($chamado !== null && $chamado['status'] === 'Concluido') {
            $_SESSION['flash_mensagem'] = "Alerta: O chamado #{$id} está Concluído e não pode ser excluído para fins de auditoria.";
            $this->redirecionar('?url=chamado/index');
        }

        $this->chamadoModel->excluir($id);
        $_SESSION['flash_mensagem'] = "Chamado #{$id} removido com sucesso";
        $this->redirecionar('?url=chamado/index');
    }

    public function exibir(): void{
        $chamadoModel = new Chamado();
        $lista = $chamadoModel->listarTodos();

        header('Content-Type: application;json; charset=utf-8');
        echo json_encode($lista,JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function filtrar(string $status){
        $chamadoModel = new Chamado();
        $lista = $chamadoModel->listarPorStatus($status);
        header('Content-Type: application;json; charset=utf-8');
        echo json_encode($lista,JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    // 03 - MVC - S3_R1_AT1
    public function apiListar(): void {
        $lista = $this->chamadoModel->listarTodos();
        $this->jsonResponse([
            'sucesso' => true,
            'total' => count($lista),
            'dados' => $lista
        ], 200);
    }
}


?>