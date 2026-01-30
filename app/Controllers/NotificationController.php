<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();

        $user = $this->user();
        $notifications = Notification::getByUser($user['id'], 50);

        $this->view('notifications.index', [
            'title' => 'Notificações',
            'user' => $user,
            'notifications' => $notifications,
            'flash' => $this->getFlash(),
            'unreadCount' => Notification::countUnread($user['id']),
        ]);
    }

    public function markAsRead(string $id): void
    {
        $this->requireAuth();

        Notification::markAsRead((int) $id);

        $this->json(['success' => true]);
    }

    public function markAllAsRead(): void
    {
        $this->requireAuth();

        $user = $this->user();
        Notification::markAllAsRead($user['id']);

        $this->json(['success' => true]);
    }

    public function getUnread(): void
    {
        $this->requireAuth();

        $user = $this->user();
        $notifications = Notification::getUnreadByUser($user['id']);

        $this->json([
            'success' => true,
            'notifications' => $notifications,
            'count' => count($notifications),
        ]);
    }
}
