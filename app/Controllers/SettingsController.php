<?php

namespace app\Controllers;

use app\Core\Controller;
use app\Core\Request;
use app\Models\Setting;
use app\Core\Application;

class SettingsController extends Controller
{
    public function index(Request $request)
    {
        $this->requireAuth(['Admin']);

        $settingsRaw = Setting::findAll();
        $settings = [];
        foreach ($settingsRaw as $s) {
             $settings[$s->setting_key] = $s->setting_value;
        }

        return $this->render('settings/index', ['settings' => $settings]);
    }

    public function save(Request $request)
    {
        $this->requireAuth(['Admin']);

        if ($request->isPost()) {
             $data = $request->getBody();

             // Avoid saving csrf_token into the DB
             unset($data['csrf_token']);

             // Handle File Uploads (Logos / QR Code)
             $uploadDir = ROOT_DIR . '/uploads/settings/';
             if (!is_dir($uploadDir)) {
                 mkdir($uploadDir, 0755, true);
             }

             foreach (['app_logo', 'payment_qr'] as $fileKey) {
                 if (isset($_FILES[$fileKey]) && $_FILES[$fileKey]['error'] === UPLOAD_ERR_OK) {
                     $fileName = uniqid() . '-' . basename($_FILES[$fileKey]['name']);
                     if (move_uploaded_file($_FILES[$fileKey]['tmp_name'], $uploadDir . $fileName)) {
                         $data[$fileKey] = 'uploads/settings/' . $fileName;
                     }
                 }
             }

             foreach ($data as $key => $value) {
                 // Do not overwrite password-like settings if empty
                 if (in_array($key, ['smtp_pass', 'vapid_private_key', 'razorpay_webhook_secret', 'cashfree_webhook_secret']) && empty($value)) {
                     continue;
                 }
                 Setting::set($key, $value);
             }

             Application::$app->logAudit('Settings Updated', 'System', null);
             Application::$app->session->setFlash('success', 'Settings updated successfully.');
             $this->redirect('/settings');
        }
    }
}
