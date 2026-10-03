<?php

namespace app\Controllers;

use app\Core\CrudController;
use app\Models\Lead;

class LeadController extends CrudController
{
    protected function getModelClass(): string
    {
        return Lead::class;
    }

    protected function getViewPath(): string
    {
        return 'leads/';
    }

    protected function getAllowedRoles(): array
    {
        return ['Admin', 'Manager'];
    }
}
