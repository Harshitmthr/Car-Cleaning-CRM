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
