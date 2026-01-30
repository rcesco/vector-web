<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\EpiRequest;
use App\Models\Notification;

class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();

        $user = $this->user();
        $stats = EpiRequest::getStats();
        $notifications = Notification::getUnreadByUser($user['id']);
        $unreadCount = count($notifications);

        // Para admin/supervisor, mostrar solicitações pendentes
        $pendingRequests = [];
        if (in_array($user['role'], ['admin', 'supervisor'])) {
            $pendingRequests = EpiRequest::getPending();
        }

        // Para todos, mostrar suas próprias solicitações recentes
        $myRequests = EpiRequest::getByUser($user['id']);
        $myRequests = array_slice($myRequests, 0, 5);

        $this->view('dashboard.index', [
            'title' => 'Dashboard',
            'user' => $user,
            'stats' => $stats,
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
            'pendingRequests' => $pendingRequests,
            'myRequests' => $myRequests,
            'flash' => $this->getFlash(),
        ]);
    }
}
