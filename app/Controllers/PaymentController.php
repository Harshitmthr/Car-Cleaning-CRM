<?php

namespace app\Controllers;

use app\Core\CrudController;
use app\Models\Payment;

class PaymentController extends CrudController
{
    protected function getModelClass(): string
    {
        return Payment::class;
    }

    protected function getViewPath(): string
    {
        return 'payments/';
    }

    protected function getAllowedRoles(): array
    {
        // Admin, Manager, and Supervisor (if enabled) can view payments
        return ['Admin', 'Manager', 'Supervisor'];
    }
}
