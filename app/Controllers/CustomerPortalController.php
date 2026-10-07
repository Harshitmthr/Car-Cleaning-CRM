<?php

namespace app\Controllers;

use app\Core\Controller;
use app\Core\Request;
use app\Core\Application;
use app\Models\Customer;
use app\Models\Vehicle;
use app\Models\Payment;

class CustomerPortalController extends Controller
{
    public function dashboard(Request $request)
    {
        // Enforce customer access only
        if (Application::$app->session->get('user_type') !== 'customer') {
            $this->redirect('/login');
        }

        $customerId = Application::$app->session->get('user_id');
        $customer = Customer::findOne(['id' => $customerId]);
        if (!$customer) {
            Application::$app->session->destroy();
            $this->redirect('/login');
        }

        // Fetch user's vehicles
        $sql = "SELECT * FROM vehicles WHERE customer_id = :cid";
        $stmt = Vehicle::prepare($sql);
        $stmt->execute([':cid' => $customerId]);
        $vehicles = $stmt->fetchAll();

        // Fetch recent payments (simplified)
        $sql = "SELECT * FROM payments WHERE customer_id = :cid AND deleted_at IS NULL ORDER BY date DESC LIMIT 5";
        $stmt = Payment::prepare($sql);
        $stmt->execute([':cid' => $customerId]);
        $payments = $stmt->fetchAll();

        // Fetch assigned packages
        $sql = "SELECT cp.*, p.name as package_name, p.description, p.frequency, p.price
                FROM customer_packages cp
                JOIN packages p ON cp.package_id = p.id
                WHERE cp.customer_id = :cid AND cp.status = 'Active'";
        $stmt = Customer::prepare($sql);
        $stmt->execute([':cid' => $customerId]);
        $packages = $stmt->fetchAll();

        // Fetch open complaints
        $sql = "SELECT * FROM complaints WHERE customer_id = :cid AND deleted_at IS NULL ORDER BY created_at DESC LIMIT 5";
        $stmt = \app\Models\Complaint::prepare($sql);
        $stmt->execute([':cid' => $customerId]);
        $complaints = $stmt->fetchAll();

        // Fetch location-based plans available for the customer's area
        $availablePlans = [];
        if ($customer->area_id) {
             // In a robust schema, there's a pivot mapping. Here we fallback to all packages to allow selection if no direct area map.
             $availablePlans = \app\Models\Package::findAll();
        } else {
             $availablePlans = \app\Models\Package::findAll();
        }

        // Calculate outstanding dues based on package value minus successful payments
        // We calculate total value of active packages
        $totalDues = 0;
        foreach ($packages as $pkg) {
             // For simplicity, adding package price directly.
             // Real system might calculate based on months active
             $totalDues += floatval($pkg['price']);
        }

        $totalPaid = 0;
        $sqlPaid = "SELECT SUM(amount) as total FROM payments WHERE customer_id = :cid AND status = 'Success' AND deleted_at IS NULL";
        $stmtPaid = Payment::prepare($sqlPaid);
        $stmtPaid->execute([':cid' => $customerId]);
        $paidResult = $stmtPaid->fetch();
        if ($paidResult && $paidResult['total']) {
            $totalPaid = floatval($paidResult['total']);
        }

        $outstandingDues = max(0, $totalDues - $totalPaid);

        $paymentQr = \app\Models\Setting::get('payment_qr');

        // Render customer dashboard
        return $this->render('portal/dashboard', [
            'customer' => $customer,
            'vehicles' => $vehicles,
            'payments' => $payments,
            'packages' => $packages,
            'availablePlans' => $availablePlans,
            'complaints' => $complaints,
            'outstandingDues' => $outstandingDues,
            'paymentQr' => $paymentQr
        ]);
    }

    public function updateProfile(Request $request)
    {
        if (Application::$app->session->get('user_type') !== 'customer') {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        if ($request->isPost()) {
            $data = $request->getBody();
            $customerId = Application::$app->session->get('user_id');
            $customer = Customer::findOne(['id' => $customerId]);

            if ($customer) {
                // Customers can only update specific profile fields
                $customer->address = $data['address'] ?? $customer->address;
                $customer->landmark = $data['landmark'] ?? $customer->landmark;
                $customer->lat = $data['lat'] ?? $customer->lat;
                $customer->lng = $data['lng'] ?? $customer->lng;

                if ($customer->update()) {
                     Application::$app->session->setFlash('success', 'Profile and location updated.');
                } else {
                     Application::$app->session->setFlash('error', 'Failed to update profile.');
                }
            }
            $this->redirect('/portal');
        }
    }
}
