<?php

class Router {
    private $routes = [];
    

    public function get($path, $callback) {
        $this->routes['GET'][$path] = $callback;
    }

    public function post($path, $callback) {
        $this->routes['POST'][$path] = $callback;
    }

    public function run() {
        $method = $_SERVER['REQUEST_METHOD'];

        // PATH_INFO est défini quand l'URL est /index.php/api/products
        // Sans .htaccess les appels API JS passent par ce mécanisme
        if (!empty($_SERVER['PATH_INFO'])) {
            $uri = $_SERVER['PATH_INFO'];
        } else {
            // Accès direct à /public/ → on strip la base pour obtenir "/"
            $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
            $raw  = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            $uri  = '/' . ltrim(substr($raw, strlen($base)), '/');
        }

        if (isset($this->routes[$method][$uri])) {
            call_user_func($this->routes[$method][$uri]);
            return;
        }

        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Route not found']);
    }
}
