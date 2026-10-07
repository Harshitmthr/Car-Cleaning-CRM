<?php

namespace app\Controllers;

use app\Core\CrudController;
use app\Core\Application;
use app\Models\Expense;

class ExpenseController extends CrudController
{
    protected function getModelClass(): string
    {
        return Expense::class;
    }

    protected function getViewPath(): string
    {
        return 'expenses/';
    }

    protected function getAllowedRoles(): array
    {
        return ['Admin', 'Manager'];
    }

    protected function beforeCreate($record, &$data): bool
    {
        // Auto-assign the creator ID from session
        $record->created_by = Application::$app->session->get('user_id');
        if (empty($record->staff_id)) {
            $record->staff_id = null;
        }
        return true;
    }
}
