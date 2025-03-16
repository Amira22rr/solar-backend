<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller {
    
    public function getNotifications() {
        return response()->json(Auth::user()->notifications);
    }

    public function markAsRead($id) {
        $notification = Notification::where('id', $id)->where('user_id', Auth::id())->first();
        
        if (!$notification) {
            return response()->json(['error' => 'Notification not found'], 404);
        }

        $notification->update(['is_read' => true]);
        return response()->json(['message' => 'Notification marked as read']);
    }
}
