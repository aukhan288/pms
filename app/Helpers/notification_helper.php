<?php

use App\Models\Notification;
use Illuminate\Database\Eloquent\Model;

if (!function_exists('pushNotification')) {
    /**
     * Create notification
     * @param Model|null $user - null for general notification
     */
    function pushNotification(?Model $user, string $type, string $title, string $message, array $data = [], bool $isGeneral = false)
    {
        if ($isGeneral) {
            return Notification::create([
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'data' => $data,
                'is_general' => true,
            ]);
        }

        return $user->notifications()->create([
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data,
        ]);
    }
}

if (!function_exists('getNotifications')) {
    /**
     * Get notifications for current user + general notifications
     */
    function getNotifications($limit = 10)
    {
        $userId = auth()->id();

        return \App\Models\Notification::where(function ($q) use ($userId) {
                $q->where('is_general', true)
                  ->orWhere('notifiable_id', $userId);
            })
            ->latest()
            ->take($limit)
            ->get();
    }
}
