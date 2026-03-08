<?php

declare(strict_types=1);

namespace App\Core;

class BaseController
{
    protected array $appConfig;

    public function __construct()
    {
        $this->appConfig = require __DIR__ . '/../../config/app.php';
    }

    protected function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            http_response_code(404);
            echo 'View not found';
            return;
        }

        include __DIR__ . '/../views/layouts/header.php';
        include $viewFile;
        include __DIR__ . '/../views/layouts/footer.php';
    }

    protected function json(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    }
}
