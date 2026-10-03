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
        return ['Admin', 'Manager', 'Supervisor'];
    }
}
