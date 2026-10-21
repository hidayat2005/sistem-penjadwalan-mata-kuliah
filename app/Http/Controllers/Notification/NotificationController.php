<?php

declare(strict_types=1);

namespace App\Http\Controllers\Notification;

use App\Contracts\Services\NotificationServiceInterface;
use App\Http\Controllers\Controller;

class NotificationController extends Controller
{
    public function __construct(protected NotificationServiceInterface $notificationService) {}

    public function index()
    {
        $userId = auth()->id();
        $notifications = $this->notificationService->getUserNotifications($userId);
        $unreadCount = $this->notificationService->getUnreadCount($userId);

        return view('notification.index', compact('notifications', 'unreadCount'));
    }

    public function markAsRead(int $id)
    {
        $this->notificationService->markAsRead((int) auth()->id(), $id);

        if (request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('notifications.index');
    }

    public function markAllAsRead()
    {
        $userId = auth()->id();
        $this->notificationService->markAllAsRead($userId);

        if (request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('notifications.index')
            ->with('success', 'Semua notifikasi ditandai sudah dibaca');
    }
}