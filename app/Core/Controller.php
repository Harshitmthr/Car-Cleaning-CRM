<?php

namespace app\Core;

class Controller
{
    public function render($view, $params = [])
    {
        return Application::$app->view($view, $params);
    }

    public function redirect($url)
    {
        // Redirect relative to BASE_URL if it doesn't start with http
        if (strpos($url, 'http') !== 0) {
            $url = BASE_URL . $url;
        }
        header("Location: $url");
        exit;
    }

    protected function json($data, $status = 200)
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
