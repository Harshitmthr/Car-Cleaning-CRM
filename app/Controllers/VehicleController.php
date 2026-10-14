<?php

namespace app\Controllers;

use app\Core\CrudController;
use app\Models\Vehicle;

class VehicleController extends CrudController
{
    protected function getModelClass(): string
    {
        return Vehicle::class;
    }

    protected function getViewPath(): string
    {
        return 'vehicles/';
    }

    protected function getAllowedRoles(): array
    {
        return ['Admin', 'Manager', 'Supervisor', 'Customer'];
    }

    public function index(\app\Core\Request $request)
    {
        $this->requireAuth($this->getAllowedRoles());

        $customer_id = $_GET['customer_id'] ?? null;
        if ($customer_id) {
            $records = Vehicle::findAll(['customer_id' => $customer_id]);
        } else {
            $records = Vehicle::findAll();
        }

        if ($request->isPost() || isset($_SERVER['HTTP_X_REQUESTED_WITH']) || $request->getMethod() === 'GET' && strpos($_SERVER['REQUEST_URI'] ?? '', '/api/vehicles') !== false) {
             return $this->json(['status' => 'success', 'data' => $records]);
        }

        return $this->render($this->getViewPath() . 'index', ['records' => $records]);
    }

    protected function canMutate(): bool
    {
        $role = \app\Core\Application::$app->session->get('user_role');
        return in_array($role, ['Admin', 'Manager', 'Supervisor', 'Customer']);
    }

    protected function beforeCreate($record, &$data): bool
    {
        if (\app\Core\Application::$app->session->get('user_role') === 'Customer') {
             $record->customer_id = \app\Core\Application::$app->session->get('user_id');
        }
        return true;
    }

    protected function beforeUpdate($record, &$data, $previousRecord = null): bool
    {
        if (\app\Core\Application::$app->session->get('user_role') === 'Customer') {
            if ($record->customer_id != \app\Core\Application::$app->session->get('user_id')) {
                \app\Core\Application::$app->session->setFlash('error', 'Unauthorized.');
                $this->redirect('/portal');
            }
        }
        return true;
    }

    public function delete(\app\Core\Request $request)
    {
        // Stop Customers from deleting vehicles via generic endpoint directly
        $role = \app\Core\Application::$app->session->get('user_role');
        if ($role === 'Customer') {
             \app\Core\Application::$app->session->setFlash('error', 'Only Admins/Managers can delete vehicles.');
             $this->redirect('/portal');
        }
        return parent::delete($request);
    }
}
