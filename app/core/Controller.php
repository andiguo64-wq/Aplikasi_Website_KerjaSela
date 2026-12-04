<?php
namespace App\Core;

abstract class Controller
{
    protected function render(string $view, array $data = [], string $layout = 'main'): void
    {
        $viewFile = ks_base_path('app/views/' . str_replace('.', '/', $view) . '.php');
        if (!is_file($viewFile)) {
            throw new \RuntimeException('View tidak ditemukan: ' . $view);
        }

        extract($data, EXTR_SKIP);
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        unset($_SESSION['_old']);

        if ($layout === 'none') {
            echo $content;
            return;
        }

        $layoutFile = ks_base_path('app/views/layouts/' . $layout . '.php');
        if (!is_file($layoutFile)) {
            echo $content;
            return;
        }
        require $layoutFile;
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . url($path));
        exit;
    }

    protected function redirectWithErrors(string $path, array $errors, array $oldInput = []): void
    {
        flash('errors', $errors);
        if ($oldInput !== []) {
            $_SESSION['_old'] = $oldInput;
        }
        $this->redirect($path);
    }

    protected function json(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
