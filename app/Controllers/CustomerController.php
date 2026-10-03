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

        if ($request->isPost() || isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
             return $this->json(['status' => 'success', 'data' => $safeCustomers]);
        }

        return $this->render('customers/index', ['records' => $safeCustomers]);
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
                \app\Core\Application::$app->logAudit('Created', 'Customer', null, null, $data);

                if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                     \app\Core\Application::$app->session->setFlash('success', 'Customer created successfully.');
                     $this->redirect('/customers');
                }
                return $this->json(['status' => 'success', 'message' => 'Customer created successfully']);
            }

            if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                 \app\Core\Application::$app->session->setFlash('error', 'Failed to save customer.');
                 $this->redirect('/customers');
            }
            return $this->json(['status' => 'error', 'message' => 'Failed to save customer'], 500);
        }

        return $this->render('customers/index');
    }

    public function delete(Request $request)
    {
        $this->requireAuth(['Admin', 'Manager']);

        if ($request->isPost()) {
            $data = $request->getBody();
            $id = $data['id'] ?? null;
            if (!$id) {
                if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                    \app\Core\Application::$app->session->setFlash('error', 'ID is required.');
                    $this->redirect('/customers');
                }
                return $this->json(['status' => 'error', 'message' => 'ID is required'], 400);
            }

            $customer = Customer::findOne(['id' => $id]);
            if ($customer) {
                $sql = "DELETE FROM customers WHERE id = :id";
                $stmt = Customer::prepare($sql);
                if ($stmt->execute([':id' => $id])) {
                    \app\Core\Application::$app->logAudit('Deleted', 'Customer', $id, $customer, null);
                    if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                        \app\Core\Application::$app->session->setFlash('success', 'Customer deleted successfully.');
                        $this->redirect('/customers');
                    }
                    return $this->json(['status' => 'success', 'message' => 'Customer deleted']);
                }
            }
            if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                 \app\Core\Application::$app->session->setFlash('error', 'Failed to delete customer.');
                 $this->redirect('/customers');
            }
            return $this->json(['status' => 'error', 'message' => 'Failed to delete'], 500);
        }
    }
}
