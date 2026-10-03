<?php

namespace app\Core;

class Request
{
    public function getMethod()
    {
        return strtolower($_SERVER['REQUEST_METHOD']);
    }

    public function isGet()
    {
        return $this->getMethod() === 'get';
    }

    public function isPost()
    {
        return $this->getMethod() === 'post';
    }

    public function getCsrfToken()
    {
        $headers = function_exists('getallheaders') ? getallheaders() : [];
        if (isset($headers['X-CSRF-Token'])) {
            return $headers['X-CSRF-Token'];
        }
        if (isset($_SERVER['HTTP_X_CSRF_TOKEN'])) {
            return $_SERVER['HTTP_X_CSRF_TOKEN'];
        }

        $body = $this->getBody();
        return $body['csrf_token'] ?? '';
    }

    public function getBody()
    {
        $body = [];

        // Handle JSON payloads
        $contentType = isset($_SERVER["CONTENT_TYPE"]) ? trim($_SERVER["CONTENT_TYPE"]) : '';
        if ($contentType === "application/json") {
            $content = trim(file_get_contents("php://input"));
            $decoded = json_decode($content, true);
            if (is_array($decoded)) {
                return $decoded; // Return raw json body, sanitization should happen at validation/model layer
            }
        }

        if ($this->isGet()) {
            foreach ($_GET as $key => $value) {
                // Return raw value. The application must sanitize inputs depending on the context
                // when displaying or use PDO prepared statements when querying.
                $body[$key] = $value;
            }
        }
        if ($this->isPost()) {
            foreach ($_POST as $key => $value) {
                $body[$key] = $value;
            }
        }
        return $body;
    }
}
