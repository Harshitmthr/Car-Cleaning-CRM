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

    public function attendance(Request $request)
    {
        // Enforce cleaner access only
        if (Application::$app->session->get('user_role') !== 'Cleaner') {
            $this->redirect('/login');
        }

        $cleanerId = Application::$app->session->get('user_id');
        $today = date('Y-m-d');

        // Fetch today's attendance record
        $sql = "SELECT * FROM attendance WHERE user_id = :uid AND date = :today";
        $stmt = \app\Models\Attendance::prepare($sql);
        $stmt->execute([':uid' => $cleanerId, ':today' => $today]);
        $attendance = $stmt->fetch();

        // Fetch recent history (last 7 days)
        $historySql = "SELECT * FROM attendance WHERE user_id = :uid ORDER BY date DESC LIMIT 7";
        $historyStmt = \app\Models\Attendance::prepare($historySql);
        $historyStmt->execute([':uid' => $cleanerId]);
        $history = $historyStmt->fetchAll();

        // Check if all jobs are completed/processed to allow checkout
        $jobsSql = "SELECT COUNT(*) as total, SUM(CASE WHEN status IN ('Pending', 'In Progress') THEN 1 ELSE 0 END) as pending FROM jobs WHERE cleaner_id = :uid AND job_date = :today";
        $jobsStmt = Job::prepare($jobsSql);
        $jobsStmt->execute([':uid' => $cleanerId, ':today' => $today]);
        $jobStats = $jobsStmt->fetch();

        $canCheckOut = ($jobStats['total'] > 0 && $jobStats['pending'] == 0) || ($jobStats['total'] == 0 && !empty($attendance) && !empty($attendance['check_in']));

        return $this->render('cleaner/attendance', [
            'attendance' => $attendance,
            'history' => $history,
            'canCheckOut' => $canCheckOut,
            'jobStats' => $jobStats,
            'layout' => 'cleaner'
        ]);
    }
}
