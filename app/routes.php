<?php
use app\Core\Application;
use app\Controllers\AuthController;
use app\Controllers\DashboardController;

Application::$app->router->get('/', [AuthController::class, 'login']);
Application::$app->router->get('/login', [AuthController::class, 'login']);
Application::$app->router->post('/login', [AuthController::class, 'login']);
Application::$app->router->get('/logout', [AuthController::class, 'logout']);

Application::$app->router->get('/dashboard', [DashboardController::class, 'index']);
