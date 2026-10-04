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
            $record->image_url = $this->handleImageUpload($_FILES['image']);
        }
        return true;
    }

    protected function beforeUpdate($record, &$data, $previousRecord = null): bool
    {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $record->image_url = $this->handleImageUpload($_FILES['image']);
        }
        return true;
    }

    private function handleImageUpload($file)
    {
        $uploadDir = ROOT_DIR . '/uploads/packages/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = uniqid() . '-' . basename($file['name']);
        $destination = $uploadDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return 'uploads/packages/' . $fileName;
        }
        return null;
    }
}
