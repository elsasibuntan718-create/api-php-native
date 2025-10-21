<?php
namespace Src;

class Router {
    private array $routes = [];

    public function add(string $method, string $path, callable $handler) {
        $this->routes[] = compact('method', 'path', 'handler');
    }

    public function run() {
        // Ambil URI yang diminta
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $method = $_SERVER['REQUEST_METHOD'];

        // Hapus base path (misal /api-php-native/public)
        $scriptName = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
        $basePath = rtrim($scriptName, '/');
        $uri = preg_replace('#^' . preg_quote($basePath) . '#', '', $uri);

        // Debug (bisa dihapus)
        // echo "URI: $uri, Method: $method";

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $route['path'] === $uri) {
                call_user_func($route['handler']);
                return;
            }
        }

        // Jika tidak ada route yang cocok
        http_response_code(404);
        echo json_encode([
            "success" => false,
            "error" => [
                "code" => 404,
                "message" => "Route not found",
                "path" => $uri
            ]
        ]);
    }
}
