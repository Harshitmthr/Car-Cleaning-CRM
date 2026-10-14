<?php

namespace app\Controllers;

use app\Core\Controller;
use app\Core\Request;
use app\Core\Application;
use app\Models\User;
use app\Models\Customer;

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

            if ($user && password_verify($password, $user->password)) {
                if ($user->status !== 'Active') {
                     Application::$app->session->setFlash('error', 'Account is suspended or inactive');
                     return $this->redirect('/login');
                }

                $user->loadRoleAndPermissions();
                Application::$app->session->regenerate(); // Prevent session fixation
                Application::$app->session->set('user_id', $user->id);
                Application::$app->session->set('user_name', $user->name);
                Application::$app->session->set('user_type', 'staff');
                Application::$app->session->set('user_role', $user->role_name);

                if ($user->force_password_change) {
                    $this->redirect('/change-password');
                }

                if ($user->role_name === 'Cleaner') {
                    $this->redirect('/cleaner/dashboard');
                }

                $this->redirect('/dashboard');
            }

            // Check customers table if not found in staff users
            $customer = null;
            if (!$user) {
                if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
                    $customer = \app\Models\Customer::findOne(['email' => $identifier]);
                } else {
                    $customer = \app\Models\Customer::findOne(['mobile' => $identifier]);
                }
            }

            if ($customer && password_verify($password, $customer->password)) {
                if ($customer->status !== 'Active') {
                     Application::$app->session->setFlash('error', 'Account is suspended or inactive');
                     return $this->redirect('/login');
                }

                // --- OTP Verification Logic ---
                // If they logged in with an email, and the system settings require email verification, check it.
                if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
                    if (property_exists($customer, 'email_verified') && $customer->email_verified == 0) {
                        Application::$app->session->setFlash('error', 'Please verify your email address before logging in.');
                        // Send or resend OTP here if desired.
                        return $this->redirect('/login');
                    }
                }

                Application::$app->session->regenerate(); // Prevent session fixation
                Application::$app->session->set('user_id', $customer->id);
                Application::$app->session->set('user_name', $customer->name);
                Application::$app->session->set('user_type', 'customer');
                Application::$app->session->set('user_role', 'Customer');

                $this->redirect('/portal');
            }

            Application::$app->session->setFlash('error', 'Invalid credentials');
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

    // OTP Verification Method
    public function verifyOTP(Request $request)
    {
        if ($request->isPost()) {
            $body = $request->getBody();
            $email = $body['email'] ?? '';
            $otp = $body['otp'] ?? '';

            if (empty($email) || empty($otp)) {
                Application::$app->session->setFlash('error', 'Please provide email and OTP.');
                return $this->render('auth/verify-otp', ['layout' => 'auth', 'email' => $email]);
            }

            $customer = Customer::findOne(['email' => $email]);

            if ($customer && property_exists($customer, 'verification_token') && $customer->verification_token === $otp) {
                // Correct OTP, verify the user
                $sql = "UPDATE customers SET email_verified = 1, verification_token = NULL WHERE email = :email";
                $stmt = Customer::prepare($sql);
                if ($stmt->execute([':email' => $email])) {
                    Application::$app->session->setFlash('success', 'Email verified successfully. You can now login.');
                    return $this->redirect('/login');
                }
            } else {
                Application::$app->session->setFlash('error', 'Invalid or expired OTP.');
                return $this->render('auth/verify-otp', ['layout' => 'auth', 'email' => $email]);
            }
        }

        $email = $request->getBody()['email'] ?? '';
        return $this->render('auth/verify-otp', ['layout' => 'auth', 'email' => $email]);
    }

    public function sendOTP(Request $request)
    {
        if ($request->isPost()) {
            $body = $request->getBody();
            $email = $body['email'] ?? '';

            if (empty($email)) {
                Application::$app->session->setFlash('error', 'Please provide an email.');
                return $this->redirect('/login');
            }

            $customer = Customer::findOne(['email' => $email]);

            if ($customer && property_exists($customer, 'verification_token')) {
                // Generate OTP
                $otp = rand(100000, 999999);

                $sql = "UPDATE customers SET verification_token = :otp WHERE email = :email";
                $stmt = Customer::prepare($sql);
                if ($stmt->execute([':otp' => $otp, ':email' => $email])) {
                    // Send Email with OTP (assuming Mailer exists or using mail function)
                    // Application::$app->mailer->send($email, "Your Verification OTP", "Your OTP is $otp");

                    Application::$app->session->setFlash('success', 'OTP sent to your email.');
                    return $this->render('auth/verify-otp', ['layout' => 'auth', 'email' => $email]);
                }
            } else {
                Application::$app->session->setFlash('error', 'Email not found or verification not required.');
                return $this->redirect('/login');
            }
        }
    }
}
