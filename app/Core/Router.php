<?php

namespace app\Core;

class Router
{
    protected array $routes = [];

    public function get($path, $callback)
    {
        $this->routes['GET'][$path] = $callback;
    }

    public function post($path, $callback)
    {
        $this->routes['POST'][$path] = $callback;
    }

    public function resolve()
    {
        $path = $this->getPath();
        $method = $_SERVER['REQUEST_METHOD'];

        $callback = $this->routes[$method][$path] ?? false;

        if ($callback === false) {
            // Check for dynamic routes later if needed
            http_response_code(404);
            return "404 Not Found";
        }

        if (is_string($callback)) {
            // Can render a view directly
            return Application::$app->view($callback);
        }

        if (is_array($callback)) {
            // Instantiate controller
            $callback[0] = new $callback[0]();
        }

        return call_user_func($callback, new Request());
    }

    public function getPath()
    {
        // Retrieve URL path relative to the base URL
        $path = $_GET['url'] ?? '/';
        $path = '/' . trim($path, '/');

        // Remove trailing slash except for root
        if ($path !== '/') {
             $path = rtrim($path, '/');
        }

        return $path;
    }
}
