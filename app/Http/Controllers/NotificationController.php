<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class NotificationController
{
    public function index(): JsonResponse
    {
        $notifications = AppNotification::query()
            ->with('safetyAlert')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(25);

        return response()->json($notifications);
    }

    public function markRead(AppNotification $notification): Response
    {
        $notification->update(['is_read' => true]);

        return response()->noContent();
    }

    public function markAllRead(): Response
    {
        AppNotification::query()->where('is_read', false)->update(['is_read' => true]);

        return response()->noContent();
    }
}
