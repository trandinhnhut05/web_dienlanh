<?php

namespace app\core;

class router{
    protected array $routes = [];

    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    public function dispatch()
    {
        $method = $_SERVER['REQUEST_METHOD'];

        // Lấy URI và bỏ query string
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Bỏ BASE_PATH
        if (defined('BASE_PATH')) {
            $uri = str_replace(BASE_PATH, '', $uri);
        }

        // Chuẩn hóa
        $uri = '/' . trim($uri, '/');

        foreach ($this->routes as $route => $handler) {

            [$routeMethod, $routePath] = explode('|', $route, 2);

            if ($routeMethod !== $method) {
                continue;
            }

            // Convert /san-pham/{slug}-{id} -> regex
            $pattern = preg_replace('#\{[a-zA-Z_]+\}#', '([^/]+)', $routePath);

            // ✅ fix riêng cho "/" (trang chủ)
            if ($routePath === '/') {
                $pattern = "#^/$#";
            } else {
                $pattern = "#^" . rtrim($pattern, '/') . "$#";
            }


            if (preg_match($pattern, $uri, $matches)) {

                array_shift($matches);

                [$controller, $action] = explode('@', $handler);

                $controllerClass = 'app\\Controllers\\' . $controller;

                if (!class_exists($controllerClass)) {
                    http_response_code(500);
                    die("Controller $controllerClass not found");
                }

                $obj = new $controllerClass();

                if (!method_exists($obj, $action)) {
                    http_response_code(500);
                    die("Method $action not found");
                }

                call_user_func_array([$obj, $action], $matches);
                return;
            }
        }

        // Không match route
        http_response_code(404);
        echo "404 - Không tìm thấy trang";
    }
}