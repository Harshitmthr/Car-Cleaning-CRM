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

    /**
     * Helper to enforce authentication.
     * Can optionally check if user has a specific role.
     */
    /**
     * @var bool Set to false in child controllers to bypass CSRF (e.g. for Webhooks)
     */
    public $enableCsrfValidation = true;

    public function verifyCsrf(Request $request)
    {
        if ($this->enableCsrfValidation && $request->isPost()) {
            $token = $request->getCsrfToken();
            $sessionToken = Application::$app->session->getCsrfToken();
            if (empty($token) || !hash_equals($sessionToken, $token)) {
                if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false) {
                    return $this->json(['error' => 'Invalid CSRF token'], 403);
                }
                Application::$app->session->setFlash('error', 'Invalid request session.');
                $this->redirect('/login');
            }
        }
    }

    protected function requireAuth($allowedRoles = [])
    {
        $userId = Application::$app->session->get('user_id');
        if (!$userId) {
             if (isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                 return $this->json(['error' => 'Unauthorized'], 401);
             }
             $this->redirect('/login');
        }

        if (!empty($allowedRoles)) {
             $userRole = Application::$app->session->get('user_role');
             if (!in_array($userRole, $allowedRoles)) {
                  if (isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                      return $this->json(['error' => 'Forbidden'], 403);
                  }
                  Application::$app->session->setFlash('error', 'You do not have permission to access this page.');
                  $this->redirect('/dashboard');
             }
        }
    }
}
