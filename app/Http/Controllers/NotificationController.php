<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function markAsRead(DatabaseNotification $notification)
    {
        $notification->markAsRead();
        return response()->json(['success' => true]);
    }
}
