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
        $sql = "SELECT * FROM payments WHERE customer_id = :cid ORDER BY date DESC LIMIT 5";
        $stmt = Payment::prepare($sql);
        $stmt->execute([':cid' => $customerId]);
        $payments = $stmt->fetchAll();

        // Render customer dashboard
        return $this->render('portal/dashboard', [
            'customer' => $customer,
            'vehicles' => $vehicles,
            'payments' => $payments
        ]);
    }
}
