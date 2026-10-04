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
        // Use REQUEST_URI minus the script directory to natively support subfolder deployments on shared hosts.
        // $_GET['url'] is flaky on Hostinger subfolders as it sometimes captures the subfolder name itself.
        $requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $scriptDir = dirname($_SERVER['SCRIPT_NAME']);

        // Normalize path separators just in case (Windows servers)
        $scriptDir = str_replace('\\', '/', $scriptDir);

        if ($scriptDir !== '/' && strpos($requestUri, $scriptDir) === 0) {
            $path = substr($requestUri, strlen($scriptDir));
        } else {
            $path = $requestUri;
        }

        // Strip out 'index.php' if it was explicitly requested in the URL
        $path = str_replace('/index.php', '', $path);
        if ($path === 'index.php') {
            $path = '';
        }

        // Final normalization to ensure path ALWAYS starts with /
        $path = '/' . trim($path, '/');

        return $path;
    }
}
