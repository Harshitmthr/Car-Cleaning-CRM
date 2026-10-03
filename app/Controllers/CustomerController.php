<?php

namespace app\Controllers;

use app\Core\Controller;
use app\Core\Request;
use app\Models\Customer;

class CustomerController extends Controller
{
    public function index()
    {
        $this->requireAuth(['Admin', 'Manager', 'Supervisor']);

        $customers = Customer::findAll();

        // Strip sensitive data before sending via API
        $safeCustomers = array_map(function($customer) {
            unset($customer->password);
            return $customer;
        }, $customers);

        // In a real app this would render a view passing $customers.
        // For the scope of this implementation, we will output JSON for API endpoints or basic view.
        return $this->json(['status' => 'success', 'data' => $safeCustomers]);
    }

    public function create(Request $request)
    {
        $this->requireAuth(['Admin', 'Manager']);

        if ($request->isPost()) {
            $data = $request->getBody();

            // Basic validation
            if (empty($data['name']) || empty($data['mobile'])) {
                return $this->json(['status' => 'error', 'message' => 'Name and mobile are required'], 400);
            }

            // Check duplicate mobile
            $existing = Customer::findOne(['mobile' => $data['mobile']]);
            if ($existing) {
                return $this->json(['status' => 'error', 'message' => 'This mobile number is already attached to an account.'], 400);
            }

            $customer = new Customer();
            $customer->loadData($data);
            $customer->customer_code = 'CUST-' . strtoupper(substr(uniqid(), -5));
            // Default password could be generated or sent via OTP
            $customer->password = password_hash($data['mobile'], PASSWORD_DEFAULT);
            $customer->join_date = date('Y-m-d');

            if ($customer->save()) {
                return $this->json(['status' => 'success', 'message' => 'Customer created successfully']);
            }

            return $this->json(['status' => 'error', 'message' => 'Failed to save customer'], 500);
        }

        return $this->json(['status' => 'error', 'message' => 'Method not allowed'], 405);
    }
}
