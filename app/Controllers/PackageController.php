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

    protected function beforeCreate($record, &$data): bool
    {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $record->image_url = \app\Helpers\UploadHelper::processImage($_FILES['image'], ROOT_DIR . '/uploads/packages');
        }
        return true;
    }

    protected function beforeUpdate($record, &$data, $previousRecord = null): bool
    {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $record->image_url = \app\Helpers\UploadHelper::processImage($_FILES['image'], ROOT_DIR . '/uploads/packages');
        }
        return true;
    }
}
