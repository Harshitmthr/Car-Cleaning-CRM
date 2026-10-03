<?php

namespace app\Core;

use app\Core\Controller;
use app\Core\Request;
use app\Core\Application;

abstract class CrudController extends Controller
{
    /**
     * @return string The fully qualified class name of the Model this controller manages.
     */
    abstract protected function getModelClass(): string;

    /**
     * @return string The base view path for rendering templates (e.g., 'customers/').
     */
    abstract protected function getViewPath(): string;

    /**
     * @return array Array of allowed roles, empty for any authenticated user.
     */
    protected function getAllowedRoles(): array
    {
        return ['Admin', 'Manager']; // Default restrictive
    }

    public function index(Request $request)
    {
        $this->requireAuth($this->getAllowedRoles());

        $modelClass = $this->getModelClass();
        $records = $modelClass::findAll();

        // Output JSON for API calls
        if ($request->isPost() || isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
             return $this->json(['status' => 'success', 'data' => $records]);
        }

        return $this->render($this->getViewPath() . 'index', ['records' => $records]);
    }

    public function view(Request $request)
    {
        $this->requireAuth($this->getAllowedRoles());

        $id = $_GET['id'] ?? null;
        if (!$id) {
            return $this->json(['status' => 'error', 'message' => 'ID is required'], 400);
        }

        $modelClass = $this->getModelClass();
        $record = $modelClass::findOne(['id' => $id]);

        if (!$record) {
             return $this->json(['status' => 'error', 'message' => 'Record not found'], 404);
        }

        return $this->json(['status' => 'success', 'data' => $record]);
    }

    public function create(Request $request)
    {
        $this->requireAuth($this->getAllowedRoles());

        if ($request->isPost()) {
            $data = $request->getBody();
            $modelClass = $this->getModelClass();
            $record = new $modelClass();

            $record->loadData($data);

            // Allow child classes to add custom before-save logic
            if ($this->beforeCreate($record, $data)) {
                if ($record->save()) {
                    Application::$app->logAudit('Created', (new \ReflectionClass($modelClass))->getShortName(), null, null, $data);

                    if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                         Application::$app->session->setFlash('success', 'Record created successfully.');
                         // Redirect back to referring page or index
                         $this->redirect($_SERVER['HTTP_REFERER'] ?? '/dashboard');
                    }
                    return $this->json(['status' => 'success', 'message' => 'Record created successfully']);
                }
            }

            if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                 Application::$app->session->setFlash('error', 'Failed to create record.');
                 $this->redirect($_SERVER['HTTP_REFERER'] ?? '/dashboard');
            }
            return $this->json(['status' => 'error', 'message' => 'Failed to create record'], 500);
        }
    }

    public function update(Request $request)
    {
        $this->requireAuth($this->getAllowedRoles());

        if ($request->isPost()) {
            $data = $request->getBody();
            $id = $data['id'] ?? null;

            if (!$id) {
                if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                    Application::$app->session->setFlash('error', 'ID is required for update.');
                    $this->redirect($_SERVER['HTTP_REFERER'] ?? '/dashboard');
                }
                return $this->json(['status' => 'error', 'message' => 'ID is required'], 400);
            }

            $modelClass = $this->getModelClass();
            $record = $modelClass::findOne(['id' => $id]);

            if (!$record) {
                if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                    Application::$app->session->setFlash('error', 'Record not found.');
                    $this->redirect($_SERVER['HTTP_REFERER'] ?? '/dashboard');
                }
                return $this->json(['status' => 'error', 'message' => 'Record not found'], 404);
            }

            // Clone previous record for audit log diff
            $previousRecord = clone $record;

            // Load new data over existing record
            $record->loadData($data);

            if ($this->beforeUpdate($record, $data)) {
                if ($record->update()) {
                    Application::$app->logAudit('Updated', (new \ReflectionClass($modelClass))->getShortName(), $id, $previousRecord, $data);

                    if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                         Application::$app->session->setFlash('success', 'Record updated successfully.');
                         $this->redirect($_SERVER['HTTP_REFERER'] ?? '/dashboard');
                    }
                    return $this->json(['status' => 'success', 'message' => 'Record updated successfully']);
                }
            }

            if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                 Application::$app->session->setFlash('error', 'Failed to update record.');
                 $this->redirect($_SERVER['HTTP_REFERER'] ?? '/dashboard');
            }
            return $this->json(['status' => 'error', 'message' => 'Failed to update record'], 500);
        }
    }

    public function delete(Request $request)
    {
        $this->requireAuth($this->getAllowedRoles());

        if ($request->isPost()) {
            $data = $request->getBody();
            $id = $data['id'] ?? null;
            if (!$id) {
                if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                    Application::$app->session->setFlash('error', 'ID is required to delete.');
                    $this->redirect($_SERVER['HTTP_REFERER'] ?? '/dashboard');
                }
                return $this->json(['status' => 'error', 'message' => 'ID is required'], 400);
            }

            $modelClass = $this->getModelClass();
            $record = $modelClass::findOne(['id' => $id]);

            if (!$record) {
                if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                    Application::$app->session->setFlash('error', 'Record not found.');
                    $this->redirect($_SERVER['HTTP_REFERER'] ?? '/dashboard');
                }
                return $this->json(['status' => 'error', 'message' => 'Record not found'], 404);
            }

            $tableName = $modelClass::tableName();
            $sql = "DELETE FROM $tableName WHERE id = :id";
            $stmt = $modelClass::prepare($sql);
            if ($stmt->execute([':id' => $id])) {
                Application::$app->logAudit('Deleted', (new \ReflectionClass($modelClass))->getShortName(), $id, $record, null);
                if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                    Application::$app->session->setFlash('success', 'Record deleted successfully.');
                    $this->redirect($_SERVER['HTTP_REFERER'] ?? '/dashboard');
                }
                return $this->json(['status' => 'success', 'message' => 'Record deleted successfully']);
            }

            if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                Application::$app->session->setFlash('error', 'Failed to delete record.');
                $this->redirect($_SERVER['HTTP_REFERER'] ?? '/dashboard');
            }
            return $this->json(['status' => 'error', 'message' => 'Failed to delete record'], 500);
        }
    }

    /**
     * Hook to override in child classes for custom logic before saving a new record.
     */
    protected function beforeCreate($record, $data): bool
    {
        return true;
    }

    /**
     * Hook to override in child classes for custom logic before updating a record.
     */
    protected function beforeUpdate($record, $data): bool
    {
        return true;
    }
}
