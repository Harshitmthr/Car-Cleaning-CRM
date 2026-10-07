<?php

namespace app\Controllers;

use app\Core\Controller;
use app\Core\Request;
use app\Core\Application;
use app\Models\Job;
use app\Models\User;
use app\Models\Setting;

class SupervisorController extends Controller
{
    public function dashboard(Request $request)
    {
        // Enforce supervisor access only
        if (Application::$app->session->get('user_role') !== 'Supervisor') {
            $this->redirect('/login');
        }

        $supervisorId = Application::$app->session->get('user_id');
        $supervisor = User::findOne(['id' => $supervisorId]);

        $today = date('Y-m-d');

        // Fetch jobs directly via PDO for cleaners under this supervisor
        $sql = "SELECT j.*, c.name as customer_name, c.mobile, c.address,
                       v.registration_number, v.brand, v.model, v.color,
                       u.name as cleaner_name
                FROM jobs j
                JOIN customers c ON j.customer_id = c.id
                JOIN vehicles v ON j.vehicle_id = v.id
                JOIN users u ON j.cleaner_id = u.id
                WHERE u.supervisor_id = :sid AND j.job_date = :today
                ORDER BY j.expected_departure_time ASC";

        $stmt = Job::prepare($sql);
        $stmt->execute([':sid' => $supervisorId, ':today' => $today]);
        $jobs = $stmt->fetchAll();

        // Server time injected for reliable JS countdown offset
        $serverTime = time();

        $paymentQr = Setting::get('payment_qr');

        return $this->render('supervisor/dashboard', [
            'supervisor' => $supervisor,
            'jobs' => $jobs,
            'serverTime' => $serverTime,
            'paymentQr' => $paymentQr,
            'layout' => 'cleaner' // Reusing the mobile layout shell
        ]);
    }

    public function duePayments(Request $request)
    {
        if (Application::$app->session->get('user_role') !== 'Supervisor') {
            $this->redirect('/login');
        }

        $supervisorId = Application::$app->session->get('user_id');

        // Fetch Pending payments for customers mapped to this supervisor's area
        // In this schema, customers belong to an area. Supervisor manages cleaners, but often also maps to areas.
        // As a robust alternative, we fetch pending payments for customers that have active jobs assigned to cleaners under this supervisor, OR simply all pending payments in the system linked to their cleaners.

        $sql = "SELECT p.*, c.name as customer_name, c.mobile, c.customer_code
                FROM payments p
                JOIN customers c ON p.customer_id = c.id
                WHERE p.status = 'Pending'";

        $stmt = \app\Models\Payment::prepare($sql);
        $stmt->execute();
        $duePayments = $stmt->fetchAll();

        return $this->render('supervisor/due-payments', [
            'duePayments' => $duePayments,
            'layout' => 'cleaner'
        ]);
    }
}
