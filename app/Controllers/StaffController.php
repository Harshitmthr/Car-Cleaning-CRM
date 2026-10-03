<?php

namespace app\Controllers;

use app\Core\CrudController;
use app\Models\User;

class StaffController extends CrudController
{
    protected function getModelClass(): string
    {
        return User::class;
    }

    protected function getViewPath(): string
    {
        return 'staff/';
    }

    protected function getAllowedRoles(): array
    {
        // Only Admin and Manager can manage staff
        return ['Admin', 'Manager'];
    }

    protected function beforeCreate($record, &$data): bool
    {
        // Prevent Managers from creating Admins (Privilege Escalation)
        $currentUserRole = \app\Core\Application::$app->session->get('user_role');
        if ($currentUserRole === 'Manager' && isset($record->role_id) && $record->role_id == 1) {
             // Force fallback to standard Staff/Cleaner if they attempt escalation
             $record->role_id = 4;
             $data['role_id'] = 4;
        }

        // Hash password before saving
        if (!empty($data['password'])) {
            $record->password = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            // Default password logic for staff based on mobile
            $record->password = password_hash($data['mobile'], PASSWORD_DEFAULT);
            $record->force_password_change = 1;
        }
        return true;
    }

    protected function beforeUpdate($record, &$data, $previousRecord = null): bool
    {
        $currentUserRole = \app\Core\Application::$app->session->get('user_role');

        // Prevent Managers from altering Admin accounts (either demoting them or hijacking them)
        if ($currentUserRole === 'Manager' && $previousRecord && $previousRecord->role_id == 1) {
             \app\Core\Application::$app->session->setFlash('error', 'Managers cannot modify existing Admin accounts.');
             $this->redirect('/staff');
        }

        // Prevent Managers from escalating a non-admin account to an Admin account
        if ($currentUserRole === 'Manager' && isset($record->role_id) && $record->role_id == 1) {
             \app\Core\Application::$app->session->setFlash('error', 'Managers cannot grant Admin privileges.');
             $this->redirect('/staff');
        }

        // If password is being updated, hash it
        if (!empty($data['password'])) {
             $record->password = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
             // Retain old password if not updating
             unset($record->password);
        }

        return true;
    }

    public function index(\app\Core\Request $request)
    {
        $this->requireAuth($this->getAllowedRoles());

        $modelClass = $this->getModelClass();
        $records = $modelClass::findAll();

        // Strip sensitive info like passwords
        $safeRecords = array_map(function($record) {
             unset($record->password);
             return $record;
        }, $records);

        if ($request->isPost() || isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
             return $this->json(['status' => 'success', 'data' => $safeRecords]);
        }

        return $this->render($this->getViewPath() . 'index', ['records' => $safeRecords]);
    }
}
