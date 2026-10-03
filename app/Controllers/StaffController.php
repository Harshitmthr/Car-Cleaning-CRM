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

    protected function beforeCreate($record, $data): bool
    {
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
