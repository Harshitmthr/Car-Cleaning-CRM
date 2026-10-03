<?php
use app\Core\Application;
use app\Controllers\AuthController;
use app\Controllers\DashboardController;

Application::$app->router->get('/', [AuthController::class, 'login']);
Application::$app->router->get('/login', [AuthController::class, 'login']);
Application::$app->router->post('/login', [AuthController::class, 'login']);
Application::$app->router->get('/logout', [AuthController::class, 'logout']);

Application::$app->router->get('/dashboard', [DashboardController::class, 'index']);
use app\Controllers\CustomerController;
use app\Controllers\JobController;
use app\Controllers\AttendanceController;

Application::$app->router->get('/customers', [CustomerController::class, 'index']);
Application::$app->router->post('/customers', [CustomerController::class, 'create']);

Application::$app->router->get('/api/jobs/daily', [JobController::class, 'dailyAssignment']);
Application::$app->router->post('/api/jobs/status', [JobController::class, 'updateStatus']);

Application::$app->router->post('/api/attendance/check-in', [AttendanceController::class, 'checkIn']);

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
Application::$app->router->get('/staff/view', [StaffController::class, 'view']);
Application::$app->router->post('/staff/delete', [StaffController::class, 'delete']);

// Packages CRUD
Application::$app->router->get('/packages', [PackageController::class, 'index']);
Application::$app->router->post('/packages', [PackageController::class, 'create']);
Application::$app->router->get('/packages/view', [PackageController::class, 'view']);
Application::$app->router->post('/packages/delete', [PackageController::class, 'delete']);

// Locations CRUD
Application::$app->router->get('/locations', [LocationController::class, 'index']);
Application::$app->router->post('/locations', [LocationController::class, 'create']);
Application::$app->router->get('/locations/view', [LocationController::class, 'view']);
Application::$app->router->post('/locations/delete', [LocationController::class, 'delete']);

use app\Controllers\LeadController;

// Leads CRUD
Application::$app->router->get('/leads', [LeadController::class, 'index']);
Application::$app->router->post('/leads', [LeadController::class, 'create']);
Application::$app->router->get('/leads/view', [LeadController::class, 'view']);
Application::$app->router->post('/leads/delete', [LeadController::class, 'delete']);

// Forced Password Change
Application::$app->router->get('/change-password', [AuthController::class, 'changePassword']);
Application::$app->router->post('/change-password', [AuthController::class, 'changePassword']);

use app\Controllers\CustomerPortalController;
use app\Controllers\CleanerController;

// Customer Portal
Application::$app->router->get('/portal', [CustomerPortalController::class, 'dashboard']);

// Cleaner Dashboard
Application::$app->router->get('/cleaner/dashboard', [CleanerController::class, 'dashboard']);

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
