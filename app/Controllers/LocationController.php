<?php

namespace app\Controllers;

use app\Core\CrudController;
use app\Models\Location;

class LocationController extends CrudController
{
    protected function getModelClass(): string
    {
        return Location::class;
    }

    protected function getViewPath(): string
    {
        return 'locations/';
    }

    protected function getAllowedRoles(): array
    {
        return ['Admin', 'Manager'];
    }
}
