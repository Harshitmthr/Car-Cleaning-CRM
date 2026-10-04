<?php

namespace app\Controllers;

use app\Core\Controller;
use app\Core\Application;
use app\Models\Customer;
use app\Models\Job;
use app\Models\Attendance;

class DashboardController extends Controller
{
    public function index()
    {
        if (!Application::$app->session->get('user_id')) {
            $this->redirect('/login');
        }

        // Fetch real metrics
        $today = date('Y-m-d');

        // Count Active Customers
        $sql = "SELECT COUNT(*) as count FROM customers WHERE status = 'Active'";
        $stmt = Customer::prepare($sql);
        $stmt->execute();
        $activeCustomers = $stmt->fetch()['count'] ?? 0;

        // Count Today's Jobs
        $sql = "SELECT COUNT(*) as count FROM jobs WHERE job_date = :today";
        $stmt = Job::prepare($sql);
        $stmt->bindValue(':today', $today);
        $stmt->execute();
        $todaysJobs = $stmt->fetch()['count'] ?? 0;

        // Count Pending Jobs
        $sql = "SELECT COUNT(*) as count FROM jobs WHERE job_date = :today AND status = 'Pending'";
        $stmt = Job::prepare($sql);
        $stmt->bindValue(':today', $today);
        $stmt->execute();
        $pendingJobs = $stmt->fetch()['count'] ?? 0;

        // Outstanding Dues (sum of payments where status is pending)
        $sql = "SELECT SUM(amount) as total FROM payments WHERE status = 'Pending'";
        $stmt = Application::$app->db->pdo->prepare($sql);
        $stmt->execute();
        $outstandingDues = $stmt->fetch()['total'] ?? 0;

        // Fetch Recent Jobs (Simplified joined query for dashboard view)
        $sql = "SELECT j.status, j.job_date, c.name as customer_name, c.customer_code,
                       v.registration_number, v.model, u.name as cleaner_name
                FROM jobs j
                JOIN customers c ON j.customer_id = c.id
                JOIN vehicles v ON j.vehicle_id = v.id
                JOIN users u ON j.cleaner_id = u.id
                ORDER BY j.id DESC LIMIT 5";
        $stmt = Job::prepare($sql);
        $stmt->execute();
        $recentJobs = $stmt->fetchAll();

        return $this->render('dashboard', [
            'activeCustomers' => $activeCustomers,
            'todaysJobs' => $todaysJobs,
            'pendingJobs' => $pendingJobs,
            'outstandingDues' => number_format((float)$outstandingDues, 2),
            'recentJobs' => $recentJobs
        ]);
    }
}
