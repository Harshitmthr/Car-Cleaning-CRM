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

Application::$app->router->get('/api/customers', [CustomerController::class, 'index']);
Application::$app->router->post('/api/customers', [CustomerController::class, 'create']);

Application::$app->router->get('/api/jobs/daily', [JobController::class, 'dailyAssignment']);
Application::$app->router->post('/api/jobs/status', [JobController::class, 'updateStatus']);

Application::$app->router->post('/api/attendance/check-in', [AttendanceController::class, 'checkIn']);

use app\Controllers\WebhookController;
use app\Controllers\SystemUpdateController;

// Webhooks
Application::$app->router->post('/webhook/razorpay', [WebhookController::class, 'razorpay']);
Application::$app->router->post('/webhook/cashfree', [WebhookController::class, 'cashfree']);

// System Updates
Application::$app->router->get('/api/system/updates', [SystemUpdateController::class, 'index']);
Application::$app->router->post('/api/system/updates/upload', [SystemUpdateController::class, 'upload']);

use app\Controllers\StaffController;
use app\Controllers\PackageController;
use app\Controllers\LocationController;

// Staff CRUD API
Application::$app->router->get('/api/staff', [StaffController::class, 'index']);
Application::$app->router->post('/api/staff', [StaffController::class, 'create']);
Application::$app->router->get('/api/staff/view', [StaffController::class, 'view']);
Application::$app->router->post('/api/staff/delete', [StaffController::class, 'delete']);

// Packages CRUD API
Application::$app->router->get('/api/packages', [PackageController::class, 'index']);
Application::$app->router->post('/api/packages', [PackageController::class, 'create']);
Application::$app->router->get('/api/packages/view', [PackageController::class, 'view']);
Application::$app->router->post('/api/packages/delete', [PackageController::class, 'delete']);

// Locations CRUD API
Application::$app->router->get('/api/locations', [LocationController::class, 'index']);
Application::$app->router->post('/api/locations', [LocationController::class, 'create']);
Application::$app->router->get('/api/locations/view', [LocationController::class, 'view']);
Application::$app->router->post('/api/locations/delete', [LocationController::class, 'delete']);
