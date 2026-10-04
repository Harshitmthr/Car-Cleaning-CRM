<?php

namespace app\Controllers;

use app\Core\Controller;
use app\Core\Request;
use app\Core\Application;
use app\Models\Job;
use app\Models\User;
use app\Models\Setting;

class CleanerController extends Controller
{
    public function dashboard(Request $request)
    {
        // Enforce cleaner access only
        if (Application::$app->session->get('user_role') !== 'Cleaner') {
            $this->redirect('/login');
        }

        $cleanerId = Application::$app->session->get('user_id');
        $cleaner = User::findOne(['id' => $cleanerId]);

        $today = date('Y-m-d');

        // Fetch jobs directly via PDO for cleaner join
        $sql = "SELECT j.*, c.name as customer_name, c.mobile, c.address, c.lat, c.lng,
                       v.registration_number, v.brand, v.model, v.color, v.parking_location
                FROM jobs j
                JOIN customers c ON j.customer_id = c.id
                JOIN vehicles v ON j.vehicle_id = v.id
                WHERE j.cleaner_id = :cid AND j.job_date = :today
                ORDER BY j.expected_departure_time ASC";

        $stmt = Job::prepare($sql);
        $stmt->execute([':cid' => $cleanerId, ':today' => $today]);
        $jobs = $stmt->fetchAll();

        // Server time injected for reliable JS countdown offset
        $serverTime = time();

        $paymentQr = Setting::get('payment_qr');
        $enablePayment = Setting::get('enable_cleaner_payment', '0');

        return $this->render('cleaner/dashboard', [
            'cleaner' => $cleaner,
            'jobs' => $jobs,
            'serverTime' => $serverTime,
            'paymentQr' => $paymentQr,
            'enablePayment' => $enablePayment,
            'layout' => 'cleaner' // Native app feel for cleaner
        ]);
    }
}
