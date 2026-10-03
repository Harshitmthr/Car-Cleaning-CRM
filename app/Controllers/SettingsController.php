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

             foreach ($data as $key => $value) {
                 Setting::set($key, $value);
             }

             Application::$app->logAudit('Settings Updated', 'System', null);
             Application::$app->session->setFlash('success', 'Settings updated successfully.');
             $this->redirect('/settings');
        }
    }
}
