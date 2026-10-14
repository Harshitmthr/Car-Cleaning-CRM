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

        // Only fetch non-deleted customers
        $sql = "SELECT c.*,
                (SELECT GROUP_CONCAT(p.name SEPARATOR ', ') FROM customer_packages cp JOIN packages p ON cp.package_id = p.id WHERE cp.customer_id = c.id AND cp.status = 'Active') as active_packages
                FROM customers c
                WHERE c.status != 'Deleted' OR c.status IS NULL";
        $stmt = Customer::prepare($sql);
        $stmt->execute();
        $customers = $stmt->fetchAll();

        // Strip sensitive data before sending via API
        $safeCustomers = array_map(function($customer) {
            unset($customer['password']);
            return (object)$customer;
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
                if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                     \app\Core\Application::$app->session->setFlash('error', 'Name and mobile are required');
                     $this->redirect('/customers');
                }
                return $this->json(['status' => 'error', 'message' => 'Name and mobile are required'], 400);
            }

            // Check duplicate mobile
            $existing = Customer::findOne(['mobile' => $data['mobile']]);
            if ($existing) {
                if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                     \app\Core\Application::$app->session->setFlash('error', 'This mobile number is already attached to an account.');
                     $this->redirect('/customers');
                }
                return $this->json(['status' => 'error', 'message' => 'This mobile number is already attached to an account.'], 400);
            }

            // Check duplicate email if provided
            if (!empty($data['email'])) {
                $existingEmail = Customer::findOne(['email' => $data['email']]);
                if ($existingEmail) {
                    if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                         \app\Core\Application::$app->session->setFlash('error', 'User already exists with this email address.');
                         $this->redirect('/customers');
                    }
                    return $this->json(['status' => 'error', 'message' => 'User already exists with this email address.'], 400);
                }
            }

            $customer = new Customer();
            $customer->loadData($data);
            $customer->customer_code = 'CUST-' . strtoupper(substr(uniqid(), -5));
            // Custom password if provided, else generated/mobile
            $password = !empty($data['password']) ? $data['password'] : $data['mobile'];
            $customer->password = password_hash($password, PASSWORD_DEFAULT);
            $customer->join_date = date('Y-m-d');

            if ($customer->save()) {
                // Now save vehicle if provided
                if (!empty($data['vehicle_reg'])) {
                    $vehicleData = [
                        'customer_id' => \app\Core\Application::$app->db->pdo->lastInsertId(),
                        'vehicle_type' => $data['vehicle_type'] ?? '',
                        'brand' => $data['vehicle_brand'] ?? '',
                        'model' => $data['vehicle_model'] ?? '',
                        'registration_number' => $data['vehicle_reg'] ?? ''
                    ];

                    try {
                        $sql = "INSERT INTO vehicles (customer_id, type, brand, model, registration_number) VALUES (:customer_id, :vehicle_type, :brand, :model, :registration_number)";
                        $stmt = \app\Models\Vehicle::prepare($sql);
                        $stmt->execute($vehicleData);
                    } catch (\Exception $e) {
                        error_log("Failed to save vehicle during customer creation: " . $e->getMessage());
                    }
                }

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

    public function update(Request $request)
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
            if (!$customer) {
                if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                    \app\Core\Application::$app->session->setFlash('error', 'Customer not found.');
                    $this->redirect('/customers');
                }
                return $this->json(['status' => 'error', 'message' => 'Customer not found'], 404);
            }

            // Check duplicate mobile
            $existing = Customer::findOne(['mobile' => $data['mobile']]);
            if ($existing && $existing->id != $id) {
                if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                     \app\Core\Application::$app->session->setFlash('error', 'This mobile number is already attached to an account.');
                     $this->redirect('/customers');
                }
                return $this->json(['status' => 'error', 'message' => 'This mobile number is already attached to an account.'], 400);
            }

            // Check duplicate email if provided
            if (!empty($data['email'])) {
                $existingEmail = Customer::findOne(['email' => $data['email']]);
                if ($existingEmail && $existingEmail->id != $id) {
                    if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                         \app\Core\Application::$app->session->setFlash('error', 'User already exists with this email address.');
                         $this->redirect('/customers');
                    }
                    return $this->json(['status' => 'error', 'message' => 'User already exists with this email address.'], 400);
                }
            }

            $customer->loadData($data);

            // Password update if provided
            if (!empty($data['password'])) {
                $customer->password = password_hash($data['password'], PASSWORD_DEFAULT);
            }

            if ($customer->update()) {
                // If vehicle details are provided during edit, add them
                if (!empty($data['vehicle_reg'])) {
                    $vehicleData = [
                        'customer_id' => $customer->id,
                        'vehicle_type' => $data['vehicle_type'] ?? '',
                        'brand' => $data['vehicle_brand'] ?? '',
                        'model' => $data['vehicle_model'] ?? '',
                        'registration_number' => $data['vehicle_reg'] ?? ''
                    ];
                    try {
                        $sql = "INSERT INTO vehicles (customer_id, type, brand, model, registration_number) VALUES (:customer_id, :vehicle_type, :brand, :model, :registration_number)";
                        $stmt = \app\Models\Vehicle::prepare($sql);
                        $stmt->execute($vehicleData);
                    } catch (\Exception $e) {
                        error_log("Failed to save vehicle during customer update: " . $e->getMessage());
                    }
                }

                \app\Core\Application::$app->logAudit('Updated', 'Customer', $id, null, $data);

                if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                     \app\Core\Application::$app->session->setFlash('success', 'Customer updated successfully.');
                     $this->redirect('/customers');
                }
                return $this->json(['status' => 'success', 'message' => 'Customer updated successfully']);
            }

            if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                 \app\Core\Application::$app->session->setFlash('error', 'Failed to update customer.');
                 $this->redirect('/customers');
            }
            return $this->json(['status' => 'error', 'message' => 'Failed to update customer'], 500);
        }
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

            $vehicle_id = !empty($data['vehicle_id']) ? $data['vehicle_id'] : null;

            // Optional: check if vehicle already has an active package
            if ($vehicle_id) {
                $checkSql = "SELECT id FROM customer_packages WHERE vehicle_id = :vid AND status = 'Active'";
                $checkStmt = Customer::prepare($checkSql);
                $checkStmt->execute([':vid' => $vehicle_id]);
                if ($checkStmt->fetch()) {
                    if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                        \app\Core\Application::$app->session->setFlash('error', 'This vehicle already has an active package.');
                        $this->redirect('/customers');
                    }
                    return $this->json(['status' => 'error', 'message' => 'Vehicle already has an active package'], 400);
                }
            }

            $sql = "INSERT INTO customer_packages (customer_id, package_id, vehicle_id, start_date, assigned_by)
                    VALUES (:cid, :pid, :vid, :sdate, :uid)";
            $stmt = Customer::prepare($sql);
            try {
                $stmt->execute([
                    ':cid' => $data['customer_id'],
                    ':pid' => $data['package_id'],
                    ':vid' => $vehicle_id,
                    ':sdate' => $data['start_date'],
                    ':uid' => \app\Core\Application::$app->session->get('user_id')
                ]);

                \app\Core\Application::$app->logAudit('Assigned Package', 'Customer', $data['customer_id'], null, ['package_id' => $data['package_id'], 'vehicle_id' => $vehicle_id]);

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
                try {
                    // Start transaction
                    $pdo = Customer::prepare("SELECT 1")->closeCursor() ? null : null; // Hack to get PDO if needed, better to use app wide

                    // Actually, soft delete is safer to avoid 500s from foreign keys on jobs/payments/vehicles.
                    // We will update status to 'Deleted' and soft delete to preserve references.
                    $sql = "UPDATE customers SET status = 'Deleted', deleted_at = NOW() WHERE id = :id";
                    $stmt = Customer::prepare($sql);

                    if ($stmt->execute([':id' => $id])) {
                        \app\Core\Application::$app->logAudit('Deleted', 'Customer', $id, $customer, null);
                        if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                            \app\Core\Application::$app->session->setFlash('success', 'Customer soft-deleted successfully.');
                            $this->redirect('/customers');
                        }
                        return $this->json(['status' => 'success', 'message' => 'Customer soft-deleted']);
                    }
                } catch (\PDOException $e) {
                    if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                        \app\Core\Application::$app->session->setFlash('error', 'Failed to delete customer: ' . $e->getMessage());
                        $this->redirect('/customers');
                    }
                    return $this->json(['status' => 'error', 'message' => 'Database error: cannot delete due to related records.']);
                }
            }
            if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                 \app\Core\Application::$app->session->setFlash('error', 'Customer not found or failed to delete.');
                 $this->redirect('/customers');
            }
            return $this->json(['status' => 'error', 'message' => 'Failed to delete'], 500);
        }
    }
}
