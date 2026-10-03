<?php

namespace app\Core;

class Application
{
    public static Application $app;
    public Router $router;
    public Database $db;
    public Session $session;

    public function __construct()
    {
        self::$app = $this;
        $this->router = new Router();

        // Start session early
        $this->session = new Session();

        // Connect DB if configured
        if (defined('DB_HOST')) {
            $this->db = new Database(DB_HOST, DB_NAME, DB_USER, DB_PASS);
        }

        $this->loadRoutes();
    }

    private function loadRoutes()
    {
        // Load defined routes. Could be moved to a routes.php file.
        $routesFile = ROOT_DIR . '/app/routes.php';
        if (file_exists($routesFile)) {
            require_once $routesFile;
        }
    }

    public function run()
    {
        try {
            echo $this->router->resolve();
        } catch (\Exception $e) {
            // Global exception handler
            http_response_code(500);
            error_log($e->getMessage()); // Log securely
            if (defined('ENV') && ENV === 'dev') {
                 echo "Error: " . $e->getMessage();
            } else {
                 echo "System Execution Error (500). Please contact administrator.";
            }
        }
    }

    public function logAudit($actionType, $entity, $entityId, $prevValue = null, $newValue = null)
    {
        $log = new \app\Models\AuditLog();
        $log->user_id = $this->session->get('user_id') ?: null;
        $log->action_type = $actionType;
        $log->entity = $entity;
        $log->entity_id = $entityId;
        $log->previous_value = $prevValue ? json_encode($prevValue) : null;
        $log->new_value = $newValue ? json_encode($newValue) : null;
        $log->ip_address = $_SERVER['REMOTE_ADDR'] ?? null;

        try {
            $log->save();
        } catch (\Exception $e) {
            error_log("Audit Log Failed: " . $e->getMessage());
        }
    }

    public function view($view, $params = [])
    {
        // Add layout handling
        $layoutName = $params['layout'] ?? 'main';

        $layoutContent = $this->layoutContent($layoutName);
        $viewContent = $this->renderOnlyView($view, $params);

        // If layout is explicitly set to false or empty, just return view content
        if (!$layoutName || $layoutName === 'none') {
             return $viewContent;
        }

        return str_replace('{{content}}', $viewContent, $layoutContent);
    }

    protected function layoutContent($layoutName)
    {
        ob_start();
        $layoutPath = ROOT_DIR . "/app/Views/layouts/$layoutName.php";
        if (file_exists($layoutPath)) {
            include_once $layoutPath;
        } else {
            // Fallback to a bare layout if specified doesn't exist
            echo "{{content}}";
        }
        return ob_get_clean();
    }

    protected function renderOnlyView($view, $params)
    {
        foreach ($params as $key => $value) {
            $$key = $value;
        }
        ob_start();
        include_once ROOT_DIR . "/app/Views/$view.php";
        return ob_get_clean();
    }
}
