<?php
class Router {
    private $routes = [];

    public function get($uri, $action) {
        $this->routes['GET'][$uri] = $action;
    }

    public function post($uri, $action) {
        $this->routes['POST'][$uri] = $action;
    }

    public function dispatch($method, $uri) {
        $uri = parse_url($uri, PHP_URL_PATH);
        $uri = ($uri != '/') ? rtrim($uri, '/') : '/';

        if (isset($this->routes[$method]) && array_key_exists($uri, $this->routes[$method])) {
            $action = $this->routes[$method][$uri];
            if (is_callable($action)) {
                call_user_func($action);
                return;
            }
            list($controller, $methodName) = explode('@', $action);
            require_once __DIR__ . '/../controllers/Controller.php';
            require_once __DIR__ . '/../controllers/' . $controller . '.php';
            $controllerInstance = new $controller();
            $controllerInstance->$methodName();
        } else {
            http_response_code(404);
            echo "404 - Página não encontrada.";
        }
    }
}

