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
