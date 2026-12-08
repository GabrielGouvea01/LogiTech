<?php 
declare(strict_types=1);

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Chamado;
use App\core\View;

class ChamadoController extends BaseController{
    private Chamado $chamadoModel;

    public function __construct(){
        $this->chamadoModel = new Chamado();
    }

    // 04 - MVC - S4_R1_AT1
    private function validarCsrf(): void
    {
        $tokenSessao = (string) ($_SESSION['csrf_token'] ?? '');
        $tokenEnviado = (string) ($_POST['csrf_token'] ?? '');

        if ($tokenSessao === '' || $tokenEnviado === '' || !hash_equals($tokenSessao, $tokenEnviado)) {
            http_response_code(403);
            exit('403 Forbidden: Token CSRF inválido ou ausente.');
        }
    }

    // 03 - MVC - S3_R1_AT1
    private function validarDadosChamado(string $titulo, string $descricao, string $prioridade, ?string $status = null): array{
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
        if ($status !== null && !in_array($status, ['Aberto', 'Em Andamento', 'Fechado'], true)) {
            $erros[] = 'Status informado é inválido.';
        }

        return $erros;
    }

    public function index(): void{
        $status = trim((string) ($_GET['status'] ?? ''));
        $chamados = $status === ''
            ? $this->chamadoModel->listarTodos()
            : $this->chamadoModel->listarPorStatus($status);

        $mensagem = $_SESSION['flash_mensagem'] ?? null;
        unset($_SESSION['flash_mensagem']);

        View::render('chamados/listar', [
            'tituloPagina' => 'Chamados Técnicos',
            'chamados' => $chamados,
            'statusFiltro' => $status,
            'mensagem' => $mensagem,
            'erros' => [],
        ]);
    }

    public function listar(): void{
        $chamadoModel = new Chamado();
        $lista = $chamadoModel->listarTodos();

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    // 03 - MVC - S3_R1_AT1
    public function criar(): void{
        $dadosAntigos = $_SESSION['flash_old'] ?? [];
        $erros = $_SESSION['flash_erros'] ?? [];
        $mensagem = $_SESSION['flash_mensagem'] ?? null;
        unset($_SESSION['flash_old'], $_SESSION['flash_erros'], $_SESSION['flash_mensagem']);

        View::render('chamados/criar', [
            'tituloPagina' => 'Novo Chamado',
            'dadosAntigos' => $dadosAntigos,
            'erros' => $erros,
            'mensagem' => $mensagem,
        ]);
    }

    // 04 - MVC - S4_R1_AT1
    public function salvar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método HTTP não permitido.');
        }

        $this->validarCsrf();

        $titulo = trim((string) ($_POST['titulo'] ?? ''));
        $descricao = trim((string) ($_POST['descricao'] ?? ''));
        $prioridade = trim((string) ($_POST['prioridade'] ?? 'Media'));

        $erros = $this->validarDadosChamado($titulo, $descricao, $prioridade);

        if (!empty($erros)) {
            $_SESSION['flash_erros'] = $erros;
            $_SESSION['flash_old'] = [
                'titulo' => $titulo,
                'descricao' => $descricao,
                'prioridade' => $prioridade,
            ];

            $this->redirecionar('?url=chamado/criar');
        }

        $chamadoModel = new Chamado();
        $sucesso = $chamadoModel->criar($titulo, $descricao, $prioridade);

        if ($sucesso) {
            $_SESSION['flash_mensagem'] = 'Chamado técnico aberto com sucesso';
        } else {
            $_SESSION['flash_mensagem'] = 'Erro interno ao registrar chamado';
        }

        $this->redirecionar('?url=chamado/index');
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
        $dadosAntigos = $_SESSION['flash_old'] ?? [];
        unset($_SESSION['flash_erros'], $_SESSION['flash_old']);

        if (!empty($dadosAntigos)) {
            $chamado = array_merge($chamado, $dadosAntigos);
        }

        View::render('chamados/editar', [
            'tituloPagina' => "Editar Chamado #{$idInt}",
            'chamado' => $chamado,
            'erros' => $erros,
        ]);
    }

    // 04 - MVC - S4_R1_AT1
    public function atualizar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método HTTP não permitido');
        }

        $this->validarCsrf();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {
            $_SESSION['flash_mensagem'] = 'ID de chamado inválido';
            $this->redirecionar('?url=chamado/index');
        }

        $chamadoModel = new Chamado();
        $chamadoAtual = $chamadoModel->buscarPorId($id);

        if ($chamadoAtual === null) {
            $_SESSION['flash_mensagem'] = "Chamado #{$id} não encontrado";
            $this->redirecionar('?url=chamado/index');
        }

        $titulo = trim((string) ($_POST['titulo'] ?? ''));
        $descricao = trim((string) ($_POST['descricao'] ?? ''));
        $prioridade = trim((string) ($_POST['prioridade'] ?? 'Media'));
        $status = trim((string) ($_POST['status'] ?? 'Aberto'));

        $erros = $this->validarDadosChamado($titulo, $descricao, $prioridade, $status);

        if ($chamadoAtual['status'] === 'Fechado' && $chamadoAtual['prioridade'] !== $prioridade) {
            $erros[] = 'Chamados fechados/concluídos não podem ter sua prioridade alterada';
        }

        if (!empty($erros)) {
            $_SESSION['flash_erros'] = $erros;
            $_SESSION['flash_old'] = compact('titulo', 'descricao', 'prioridade', 'status');
            $this->redirecionar("?url=chamado/editar/{$id}");
        }

        $chamadoModel->atualizar($id, $titulo, $descricao, $prioridade, $status);
        $_SESSION['flash_mensagem'] = "Chamado #{$id} atualizado com sucesso";
        $this->redirecionar('?url=chamado/index');
    }
    
    // 04 - MVC - S4_R1_AT1
    public function excluir(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método HTTP não permitido');
        }

        $this->validarCsrf();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {
            $_SESSION['flash_mensagem'] = 'ID de chamado inválido';
            $this->redirecionar('?url=chamado/index');
        }

        $chamadoModel = new Chamado();
        $chamadoAtual = $chamadoModel->buscarPorId($id);
        if ($chamadoAtual === null || $chamadoAtual['status'] === 'Fechado') {
            $_SESSION['flash_mensagem'] = 'Não é possível excluir um chamado inexistente ou com status Fechado';
            $this->redirecionar('?url=chamado/index');
        }

        $chamadoModel->excluir($id);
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