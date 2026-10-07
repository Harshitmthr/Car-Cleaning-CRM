<?php

namespace app\Controllers;

use app\Core\CrudController;
use app\Models\Complaint;

class ComplaintController extends CrudController
{
    protected function getModelClass(): string
    {
        return Complaint::class;
    }

    protected function getViewPath(): string
    {
        return 'complaints/';
    }

    protected function getAllowedRoles(): array
    {
        return ['Admin', 'Manager', 'Supervisor', 'Customer'];
    }

    protected function canMutate(): bool
    {
        $role = \app\Core\Application::$app->session->get('user_role');
        // Customers are allowed to create/mutate their own complaints
        return in_array($role, ['Admin', 'Manager', 'Supervisor', 'Customer']);
    }

    public function index(\app\Core\Request $request)
    {
        $this->requireAuth($this->getAllowedRoles());

        $role = \app\Core\Application::$app->session->get('user_role');
        $userId = \app\Core\Application::$app->session->get('user_id');

        // Customers can only see their own complaints
        if ($role === 'Customer') {
            $records = Complaint::findAll(['customer_id' => $userId]);
        } else {
            $records = Complaint::findAll();
        }

        if ($request->isPost() || isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
             return $this->json(['status' => 'success', 'data' => $records]);
        }

        return $this->render($this->getViewPath() . 'index', [
            'records' => $records,
            'layout' => $role === 'Customer' ? 'main' : 'main' // In a full app, customers might have a 'portal' layout
        ]);
    }

    protected function beforeCreate($record, &$data): bool
    {
        $record->complaint_number = 'CMP-' . strtoupper(substr(uniqid(), -6));
        $record->status = 'Open';

        // Force customer_id if a customer is creating it
        if (\app\Core\Application::$app->session->get('user_role') === 'Customer') {
             $record->customer_id = \app\Core\Application::$app->session->get('user_id');
        }

        return true;
    }

    protected function beforeUpdate($record, &$data, $previousRecord = null): bool
    {
        // Customers cannot edit other customers' complaints, nor update priority/status/assignment
        if (\app\Core\Application::$app->session->get('user_role') === 'Customer') {
            if ($record->customer_id != \app\Core\Application::$app->session->get('user_id')) {
                \app\Core\Application::$app->session->setFlash('error', 'Unauthorized.');
                $this->redirect('/complaints');
            }

            // Restore administrative fields from previous record rather than unsetting them
            // so they don't get written as NULL to the DB.
            if ($previousRecord) {
                $record->priority = $previousRecord->priority;
                $record->status = $previousRecord->status;
                $record->assigned_to = $previousRecord->assigned_to;
            }
        }
        return true;
    }

    public function delete(\app\Core\Request $request)
    {
        $role = \app\Core\Application::$app->session->get('user_role');
        if ($role !== 'Admin') {
            \app\Core\Application::$app->session->setFlash('error', 'Only Admins can delete complaints.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? '/complaints');
        }
        return parent::delete($request);
    }
}
