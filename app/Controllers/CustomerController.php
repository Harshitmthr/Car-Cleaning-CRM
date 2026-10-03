<?php

namespace app\Controllers;

use app\Core\Controller;
use app\Core\Request;
use app\Models\Customer;

class CustomerController extends Controller
{
    public function index(Request $request)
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

    public function assignPackage(Request $request)
    {
        $this->requireAuth(['Admin', 'Manager']);

        if ($request->isPost()) {
            $data = $request->getBody();
            if (empty($data['customer_id']) || empty($data['package_id']) || empty($data['start_date'])) {
                 if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                     \app\Core\Application::$app->session->setFlash('error', 'Missing required fields for package assignment.');
                     $this->redirect('/customers');
                 }
                 return $this->json(['error' => 'Missing fields'], 400);
            }

            $sql = "INSERT INTO customer_packages (customer_id, package_id, start_date, assigned_by)
                    VALUES (:cid, :pid, :sdate, :uid)";
            $stmt = Customer::prepare($sql);
            try {
                $stmt->execute([
                    ':cid' => $data['customer_id'],
                    ':pid' => $data['package_id'],
                    ':sdate' => $data['start_date'],
                    ':uid' => \app\Core\Application::$app->session->get('user_id')
                ]);

                \app\Core\Application::$app->logAudit('Package Assigned', 'Customer', $data['customer_id'], null, $data);

                if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                     \app\Core\Application::$app->session->setFlash('success', 'Package assigned successfully.');
                     $this->redirect('/customers');
                }
                return $this->json(['status' => 'success', 'message' => 'Package assigned']);
            } catch (\Exception $e) {
                // Resolving the perm 500 error on assignment
                error_log("Package Assignment Error: " . $e->getMessage());
                if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                     \app\Core\Application::$app->session->setFlash('error', 'Failed to assign package: ' . $e->getMessage());
                     $this->redirect('/customers');
                }
                return $this->json(['error' => 'Assignment failed'], 500);
            }
        }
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
