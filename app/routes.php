<?php
use app\Core\Application;
use app\Controllers\AuthController;
use app\Controllers\DashboardController;

Application::$app->router->get('/', [AuthController::class, 'login']);
Application::$app->router->get('/login', [AuthController::class, 'login']);
Application::$app->router->post('/login', [AuthController::class, 'login']);
Application::$app->router->get('/logout', [AuthController::class, 'logout']);

// OTP Routes
Application::$app->router->get('/verify-otp', [AuthController::class, 'verifyOTP']);
Application::$app->router->post('/verify-otp', [AuthController::class, 'verifyOTP']);
Application::$app->router->post('/send-otp', [AuthController::class, 'sendOTP']);

Application::$app->router->get('/dashboard', [DashboardController::class, 'index']);
use app\Controllers\CustomerController;
use app\Controllers\JobController;
use app\Controllers\AttendanceController;

Application::$app->router->get('/customers', [CustomerController::class, 'index']);
Application::$app->router->post('/customers', [CustomerController::class, 'create']);
Application::$app->router->post('/customers/update', [CustomerController::class, 'update']);
Application::$app->router->post('/customers/delete', [CustomerController::class, 'delete']);

Application::$app->router->get('/api/jobs/daily', [JobController::class, 'dailyAssignment']);
Application::$app->router->post('/api/jobs/status', [JobController::class, 'updateStatus']);

Application::$app->router->get('/daily-operations', [JobController::class, 'index']);
Application::$app->router->post('/daily-operations/assign', [JobController::class, 'assign']);
Application::$app->router->post('/daily-operations/delete', [JobController::class, 'delete']);

Application::$app->router->post('/api/attendance/check-in', [AttendanceController::class, 'checkIn']);
Application::$app->router->get('/attendance', [AttendanceController::class, 'index']);
Application::$app->router->get('/api/vehicles', [VehicleController::class, 'index']);

use app\Controllers\WebhookController;
use app\Controllers\SystemUpdateController;

// Webhooks
Application::$app->router->post('/webhook/razorpay', [WebhookController::class, 'razorpay']);
Application::$app->router->post('/webhook/cashfree', [WebhookController::class, 'cashfree']);

// System Updates
Application::$app->router->get('/system/updates', [SystemUpdateController::class, 'index']);
Application::$app->router->post('/system/updates/upload', [SystemUpdateController::class, 'upload']);

use app\Controllers\StaffController;
use app\Controllers\PackageController;
use app\Controllers\LocationController;

// Staff CRUD
Application::$app->router->get('/staff', [StaffController::class, 'index']);
Application::$app->router->post('/staff', [StaffController::class, 'create']);
Application::$app->router->post('/staff/update', [StaffController::class, 'update']);
Application::$app->router->get('/staff/view', [StaffController::class, 'view']);
Application::$app->router->post('/staff/delete', [StaffController::class, 'delete']);

// Packages CRUD
Application::$app->router->get('/packages', [PackageController::class, 'index']);
Application::$app->router->post('/packages', [PackageController::class, 'create']);
Application::$app->router->get('/packages/view', [PackageController::class, 'view']);
Application::$app->router->post('/packages/update', [PackageController::class, 'update']);
Application::$app->router->post('/packages/delete', [PackageController::class, 'delete']);

// Locations CRUD
Application::$app->router->get('/locations', [LocationController::class, 'index']);
Application::$app->router->post('/locations', [LocationController::class, 'create']);
Application::$app->router->get('/locations/view', [LocationController::class, 'view']);
Application::$app->router->post('/locations/update', [LocationController::class, 'update']);
Application::$app->router->post('/locations/delete', [LocationController::class, 'delete']);

use app\Controllers\LeadController;

// Leads CRUD
Application::$app->router->get('/leads', [LeadController::class, 'index']);
Application::$app->router->post('/leads', [LeadController::class, 'create']);
Application::$app->router->get('/leads/view', [LeadController::class, 'view']);
Application::$app->router->post('/leads/delete', [LeadController::class, 'delete']);
Application::$app->router->post('/leads/convert', [LeadController::class, 'convert']);

// Forced Password Change
Application::$app->router->get('/change-password', [AuthController::class, 'changePassword']);
Application::$app->router->post('/change-password', [AuthController::class, 'changePassword']);

use app\Controllers\CustomerPortalController;
use app\Controllers\CleanerController;
use app\Controllers\SupervisorController;

// Customer Portal
Application::$app->router->get('/portal', [CustomerPortalController::class, 'dashboard']);

// Cleaner Dashboard
Application::$app->router->get('/cleaner/dashboard', [CleanerController::class, 'dashboard']);
Application::$app->router->get('/cleaner/attendance', [CleanerController::class, 'attendance']);

// Supervisor Area
Application::$app->router->get('/supervisor/dashboard', [SupervisorController::class, 'dashboard']);
Application::$app->router->get('/supervisor/due-payments', [SupervisorController::class, 'duePayments']);

use app\Controllers\NotificationController;
use app\Controllers\ComplaintController;
use app\Controllers\ExpenseController;

// Web Push Subscriptions
Application::$app->router->post('/api/notifications/subscribe', [NotificationController::class, 'subscribe']);

// Complaints CRUD
Application::$app->router->get('/complaints', [ComplaintController::class, 'index']);
Application::$app->router->post('/complaints', [ComplaintController::class, 'create']);
Application::$app->router->get('/complaints/view', [ComplaintController::class, 'view']);
Application::$app->router->post('/complaints/update', [ComplaintController::class, 'update']);
Application::$app->router->post('/complaints/delete', [ComplaintController::class, 'delete']);

// Expenses CRUD
Application::$app->router->get('/expenses', [ExpenseController::class, 'index']);
Application::$app->router->post('/expenses', [ExpenseController::class, 'create']);
Application::$app->router->get('/expenses/view', [ExpenseController::class, 'view']);
Application::$app->router->post('/expenses/update', [ExpenseController::class, 'update']);
Application::$app->router->post('/expenses/delete', [ExpenseController::class, 'delete']);

use app\Controllers\VehicleController;
use app\Controllers\PaymentController;
use app\Controllers\CampaignController;

// Vehicles CRUD
Application::$app->router->get('/vehicles', [VehicleController::class, 'index']);
Application::$app->router->post('/vehicles', [VehicleController::class, 'create']);
Application::$app->router->get('/vehicles/view', [VehicleController::class, 'view']);
Application::$app->router->post('/vehicles/update', [VehicleController::class, 'update']);
Application::$app->router->post('/vehicles/delete', [VehicleController::class, 'delete']);

// Payments CRUD
Application::$app->router->get('/payments', [PaymentController::class, 'index']);
Application::$app->router->post('/payments', [PaymentController::class, 'create']);
Application::$app->router->get('/payments/view', [PaymentController::class, 'view']);
Application::$app->router->post('/payments/update', [PaymentController::class, 'update']);
Application::$app->router->post('/payments/delete', [PaymentController::class, 'delete']);

// Campaigns CRUD & Actions
Application::$app->router->get('/campaigns', [CampaignController::class, 'index']);
Application::$app->router->post('/campaigns', [CampaignController::class, 'create']);
Application::$app->router->get('/campaigns/view', [CampaignController::class, 'view']);
Application::$app->router->post('/campaigns/update', [CampaignController::class, 'update']);
Application::$app->router->post('/campaigns/delete', [CampaignController::class, 'delete']);
Application::$app->router->post('/campaigns/send', [CampaignController::class, 'send']);

// Web Push Broadcast Trigger
Application::$app->router->post('/notifications/broadcast', [NotificationController::class, 'broadcast']);
// Customer Package Assignment
Application::$app->router->post('/customers/assign-package', [CustomerController::class, 'assignPackage']);
// Payment Receipt
Application::$app->router->get('/payments/receipt', [PaymentController::class, 'receipt']);

use app\Controllers\ReportController;

// Reports
Application::$app->router->get('/reports', [ReportController::class, 'index']);

use app\Controllers\SettingsController;

// Settings
Application::$app->router->get('/settings', [SettingsController::class, 'index']);
Application::$app->router->post('/settings', [SettingsController::class, 'save']);

// Customer Portal Profile Update
Application::$app->router->post('/portal/profile', [CustomerPortalController::class, 'updateProfile']);
