<?php
declare(strict_types=1);

namespace App\core;

class View
{
    public static function escapar(mixed $valor): string
    {
        return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
    }

    public static function csrfField(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $token = self::escapar($_SESSION['csrf_token']);

        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }

    public static function render(string $view, array $dados = [], string $layout = 'layouts/base'): void
    {
        $caminhoView = __DIR__ . "/../views/{$view}.php";

        if (!file_exists($caminhoView)) {
            http_response_code(500);
            exit("Erro: View '{$view}' não encontrada.");
        }

        extract($dados);

        ob_start();
        require $caminhoView;
        $conteudo = ob_get_clean();

        $caminhoLayout = __DIR__ . "/../views/{$layout}.php";

        if (file_exists($caminhoLayout)) {
            require $caminhoLayout;
        } else {
            echo $conteudo;
        }
    }
}