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
        return ['Admin', 'Manager', 'Supervisor'];
    }

    protected function beforeCreate($record, $data): bool
    {
        $record->complaint_number = 'CMP-' . strtoupper(substr(uniqid(), -6));
        $record->status = 'Open';
        return true;
    }
}
