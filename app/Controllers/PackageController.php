<?php

namespace app\Controllers;

use app\Core\CrudController;
use app\Models\Package;

class PackageController extends CrudController
{
    protected function getModelClass(): string
    {
        return Package::class;
    }

    protected function getViewPath(): string
    {
        return 'packages/';
    }

    protected function getAllowedRoles(): array
    {
        return ['Admin', 'Manager'];
    }
}
