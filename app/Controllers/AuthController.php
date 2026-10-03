<?php

namespace app\Controllers;

use app\Core\Controller;
use app\Core\Request;
use app\Core\Application;
use app\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // If already logged in, redirect to dashboard
        if (Application::$app->session->get('user_id')) {
            $this->redirect('/dashboard');
        }

        if ($request->isPost()) {
            $body = $request->getBody();
            $identifier = $body['identifier'] ?? ''; // Can be mobile or email
            $password = $body['password'] ?? '';

            if (empty($identifier) || empty($password)) {
                 Application::$app->session->setFlash('error', 'Please fill all fields');
                 return $this->render('auth/login');
            }

            // Find user by email or mobile
            $user = null;
            if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
                $user = User::findOne(['email' => $identifier]);
            } else {
                $user = User::findOne(['mobile' => $identifier]);
            }

            // Also check customers table if not found in users
            if (!$user) {
                // Customer logic would go here, simplified for now
                // $customer = Customer::findOne(...)
            }

            if ($user && password_verify($password, $user->password)) {
                if ($user->status !== 'Active') {
                     Application::$app->session->setFlash('error', 'Account is suspended or inactive');
                     return $this->render('auth/login');
                }

                // Load role
                $user->loadRoleAndPermissions();

                Application::$app->session->regenerate(); // Prevent session fixation
                Application::$app->session->set('user_id', $user->id);
                Application::$app->session->set('user_type', 'staff');
                Application::$app->session->set('user_role', $user->role_name);

                if ($user->force_password_change) {
                    $this->redirect('/change-password');
                }

                $this->redirect('/dashboard');
            } else {
                Application::$app->session->setFlash('error', 'Invalid credentials');
            }
        }

        // Use a clean layout for login
        return $this->render('auth/login', ['layout' => 'auth']);
    }

    public function logout()
    {
        Application::$app->session->destroy();
        $this->redirect('/login');
    }

    public function changePassword(Request $request)
    {
        $userId = Application::$app->session->get('user_id');
        if (!$userId) {
            $this->redirect('/login');
        }

        if ($request->isPost()) {
            $body = $request->getBody();
            $newPassword = $body['new_password'] ?? '';
            $confirmPassword = $body['confirm_password'] ?? '';

            if (empty($newPassword) || $newPassword !== $confirmPassword) {
                 Application::$app->session->setFlash('error', 'Passwords do not match or are empty.');
                 return $this->render('auth/change-password', ['layout' => 'auth']);
            }

            // Update user password and clear force flag
            $user = User::findOne(['id' => $userId]);
            if ($user) {
                $user->password = password_hash($newPassword, PASSWORD_DEFAULT);
                $user->force_password_change = 0;

                // Use raw query for targeted update
                $sql = "UPDATE users SET password = :pwd, force_password_change = 0 WHERE id = :id";
                $stmt = User::prepare($sql);
                if ($stmt->execute([':pwd' => $user->password, ':id' => $userId])) {
                     Application::$app->logAudit('Password Changed', 'User', $userId);
                     $this->redirect('/dashboard');
                }
            }
            Application::$app->session->setFlash('error', 'Error updating password.');
        }

        return $this->render('auth/change-password', ['layout' => 'auth']);
    }
}
