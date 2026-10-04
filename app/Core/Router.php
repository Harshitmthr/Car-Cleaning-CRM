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

        $request = new Request();

        if (is_array($callback)) {
            // Instantiate controller
            $controller = new $callback[0]();
            $callback[0] = $controller;

            // Globally apply CSRF verification before executing action on POST requests
            if (method_exists($controller, 'verifyCsrf')) {
                 $controller->verifyCsrf($request);
            }
        }

        return call_user_func($callback, $request);
    }

    public function getPath()
    {
        // Retrieve URL path relative to the base URL
        $path = $_GET['url'] ?? '/';

        // Fallback to REQUEST_URI if url param is empty or not set
        if ($path === '/' && isset($_SERVER['REQUEST_URI'])) {
            $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            $scriptDir = dirname($_SERVER['SCRIPT_NAME']);

            if ($scriptDir !== '/' && strpos($requestUri, $scriptDir) === 0) {
                $path = substr($requestUri, strlen($scriptDir));
            } else {
                $path = $requestUri;
            }
        }

        $path = '/' . trim($path, '/');

        // Remove trailing slash except for root
        if ($path !== '/') {
             $path = rtrim($path, '/');
        }

        return $path;
    }
}
