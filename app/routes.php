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
