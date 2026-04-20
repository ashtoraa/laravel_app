<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
 public function all_notifications(){
        $user = Auth::user();
      $responsenotifications = $user->notifications()->orderBy('created_at', 'desc')->get();
    $notifications = $user->notifications()->orderBy('created_at', 'desc')->get();
        foreach ( $notifications as $notification) {
        if (is_null($notification->read_at)) {
            $notification->markAsRead();
        }
    }
    return response()->json([
            'success' => true,
            'data' => $responsenotifications
        ]);
     }
//////////////////////////////
}
