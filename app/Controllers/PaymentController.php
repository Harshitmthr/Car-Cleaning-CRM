<?php

namespace app\Controllers;

use app\Core\CrudController;
use app\Core\Request;
use app\Models\Payment;

class PaymentController extends CrudController
{
    protected function getModelClass(): string
    {
        return Payment::class;
    }

    protected function getViewPath(): string
    {
        return 'payments/';
    }

    protected function getAllowedRoles(): array
    {
        // Admin, Manager, and Supervisor (if enabled) can view payments
        return ['Admin', 'Manager', 'Supervisor'];
    }

    public function receipt(Request $request)
    {
        $this->requireAuth(['Admin', 'Manager', 'Supervisor', 'Customer']);

        $id = $_GET['id'] ?? null;
        if (!$id) {
            die("Payment ID required");
        }

        $payment = Payment::findOne(['id' => $id]);
        if (!$payment) {
            die("Payment not found");
        }

        // Prevent IDOR: If user is a customer, ensure this payment belongs to them
        $userRole = \app\Core\Application::$app->session->get('user_role');
        $userId = \app\Core\Application::$app->session->get('user_id');

        if ($userRole === 'Customer' && $payment->customer_id != $userId) {
            die("Unauthorized access to receipt");
        }

        // Fix Receipt 500 error by wrapping FPDF in a try-catch and verifying it exists
        $fpdfPath = ROOT_DIR . '/lib/fpdf.php';
        if (!file_exists($fpdfPath)) {
            die("PDF Library missing. Please ensure /lib/fpdf.php is bundled.");
        }

        try {
            require_once $fpdfPath;

            $pdf = new \FPDF();
            $pdf->AddPage();
            $pdf->SetFont('Arial', 'B', 16);

            // Header
            $pdf->Cell(190, 10, 'Payment Receipt', 0, 1, 'C');
            $pdf->SetFont('Arial', '', 12);
            $pdf->Cell(190, 10, 'CRM Pro Car Cleaning Services', 0, 1, 'C');
            $pdf->Ln(10);

            // Details
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(50, 10, 'Transaction ID:', 0);
            $pdf->SetFont('Arial', '', 12);
            $pdf->Cell(140, 10, $payment->internal_txn_id, 0, 1);

            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(50, 10, 'Date:', 0);
            $pdf->SetFont('Arial', '', 12);
            $pdf->Cell(140, 10, date('d M Y, h:i A', strtotime($payment->date)), 0, 1);

            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(50, 10, 'Amount:', 0);
            $pdf->SetFont('Arial', '', 12);
            $pdf->Cell(140, 10, 'INR ' . $payment->amount, 0, 1);

            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(50, 10, 'Method:', 0);
            $pdf->SetFont('Arial', '', 12);
            $pdf->Cell(140, 10, $payment->payment_method, 0, 1);

            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(50, 10, 'Status:', 0);
            $pdf->SetFont('Arial', '', 12);
            $pdf->Cell(140, 10, $payment->status, 0, 1);

            $pdf->Ln(20);
            $pdf->SetFont('Arial', 'I', 10);
            $pdf->Cell(190, 10, 'Thank you for your business.', 0, 1, 'C');

            $pdf->Output('I', 'Receipt_' . $payment->internal_txn_id . '.pdf');
            exit;

        } catch (\Exception $e) {
            error_log("PDF Generation failed: " . $e->getMessage());
            die("Unable to generate receipt. Please try again later.");
        }
    }
}
