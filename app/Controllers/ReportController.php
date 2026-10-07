<?php

namespace app\Controllers;

use app\Core\Controller;
use app\Core\Request;
use app\Core\Application;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $this->requireAuth(['Admin', 'Manager']);

        $type = $_GET['type'] ?? 'revenue';
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-t');

        $data = [];
        $title = '';

        if ($type === 'revenue') {
            $title = 'Revenue Report';
            $sql = "SELECT date(date) as report_date, payment_method, sum(amount) as total_amount
                    FROM payments
                    WHERE date >= :start AND date <= :end AND status = 'Success' AND deleted_at IS NULL
                    GROUP BY date(date), payment_method
                    ORDER BY report_date DESC";
            $stmt = Application::$app->db->pdo->prepare($sql);
            $stmt->execute([':start' => $startDate . ' 00:00:00', ':end' => $endDate . ' 23:59:59']);
            $data = $stmt->fetchAll();

        } elseif ($type === 'expenses') {
            $title = 'Expenses & Salaries Report';
            $sql = "SELECT e.*, u.name as staff_name
                    FROM expenses e
                    LEFT JOIN users u ON e.staff_id = u.id
                    WHERE e.date >= :start AND e.date <= :end AND e.deleted_at IS NULL
                    ORDER BY e.date DESC";
            $stmt = Application::$app->db->pdo->prepare($sql);
            $stmt->execute([':start' => $startDate, ':end' => $endDate]);
            $data = $stmt->fetchAll();
        }

        return $this->render('reports/index', [
            'type' => $type,
            'title' => $title,
            'data' => $data,
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);
    }
}