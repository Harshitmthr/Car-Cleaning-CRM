<?php

namespace app\Controllers;

use app\Core\Controller;
use app\Core\Application;

class DashboardController extends Controller
{
    public function index()
    {
        // Simple auth check
        if (!Application::$app->session->get('user_id')) {
            $this->redirect('/login');
        }

        return $this->render('dashboard');
    }
}
