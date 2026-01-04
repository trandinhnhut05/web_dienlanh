<?php
namespace app\core;

class view
{
    public static function render(string $view, array $data = [], string $layout = 'main'): void
    {
        extract($data);

        $baseDir = dirname(__DIR__); // .../app
        $viewFile = $baseDir . '/views/' . $view . '.php';
        $layoutFile = $baseDir . '/views/layouts/' . $layout . '.php';

        if (!file_exists($viewFile)) {
            http_response_code(500);
            die("View not found: $viewFile");
        }
        if (!file_exists($layoutFile)) {
            http_response_code(500);
            die("Layout not found: $layoutFile");
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        require $layoutFile;
    }
}
