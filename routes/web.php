<?php

use App\Core\Router;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\EpiController;
use App\Controllers\ProfileController;
use App\Controllers\NotificationController;

$router = Router::getInstance();

// Auth routes
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/logout', [AuthController::class, 'logout']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);

// Dashboard
$router->get('/', [DashboardController::class, 'index']);

// EPI routes
$router->get('/epi', [EpiController::class, 'index']);
$router->get('/epi/create', [EpiController::class, 'create']);
$router->post('/epi/store', [EpiController::class, 'store']);
$router->get('/epi/pending', [EpiController::class, 'pending']);
$router->get('/epi/all', [EpiController::class, 'all']);
$router->get('/epi/user/{userId}/card', [EpiController::class, 'userCard']);
$router->get('/epi/{id}/certificate', [EpiController::class, 'certificate']);
$router->get('/epi/{id}', [EpiController::class, 'show']);
$router->get('/epi/{id}/signature', [EpiController::class, 'signature']);
$router->post('/epi/{id}/confirm', [EpiController::class, 'confirm']);
$router->post('/epi/{id}/approve', [EpiController::class, 'approve']);
$router->post('/epi/{id}/reject', [EpiController::class, 'reject']);

// Profile routes
$router->get('/profile', [ProfileController::class, 'index']);
$router->get('/profile/edit', [ProfileController::class, 'edit']);
$router->post('/profile/update', [ProfileController::class, 'update']);
$router->get('/profile/password', [ProfileController::class, 'password']);
$router->post('/profile/password', [ProfileController::class, 'updatePassword']);

// Notification routes
$router->get('/notifications', [NotificationController::class, 'index']);
$router->post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
$router->post('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);
$router->get('/api/notifications', [NotificationController::class, 'getUnread']);
