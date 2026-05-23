<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $notifications = Notification::query()
            ->where('user_id', $request->user()->id)
            ->with('livraison.colis')
            ->latest('date_envoi')
            ->latest()
            ->paginate(12);

        if ($request->expectsJson()) {
            return response()->json([
                'unread_count' => Notification::where('user_id', $request->user()->id)->where('lu', false)->count(),
                'items' => $notifications->getCollection()->map(fn (Notification $notification) => [
                    'id' => $notification->id,
                    'message' => $notification->message,
                    'lu' => $notification->lu,
                    'date_envoi' => $notification->date_envoi?->diffForHumans(),
                ])->values(),
            ]);
        }

        return view('client.notifications.index', [
            'notifications' => $notifications,
            'unreadCount' => Notification::where('user_id', $request->user()->id)->where('lu', false)->count(),
        ]);
    }

    public function markAsRead(Request $request, Notification $notification): RedirectResponse
    {
        abort_unless($notification->user_id === $request->user()->id, 403);

        $notification->update(['lu' => true]);

        return back()->with('status', 'Notification marquée comme lue.');
    }

    public function markAllAsRead(Request $request): RedirectResponse
    {
        Notification::query()
            ->where('user_id', $request->user()->id)
            ->where('lu', false)
            ->update(['lu' => true]);

        return back()->with('status', 'Toutes les notifications ont été marquées comme lues.');
    }
}
