<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $filtre = $request->get('filtre', 'all');

        $query = Notification::where('user_id', Auth::id());

        if ($filtre === 'unread') {
            $query->where('lu', false);
        } elseif ($filtre === 'archived') {
            $query->where('lu', true);
        }

        $notifications = $query->latest()->get();

        // Regroupement par date (Aujourd'hui, Hier, Plus ancien)
        $aujourdhui = $notifications->filter(fn($n) => $n->created_at->isToday());
        $hier = $notifications->filter(fn($n) => $n->created_at->isYesterday());
        $plusAncien = $notifications->filter(fn($n) => !$n->created_at->isToday() && !$n->created_at->isYesterday());

        return view('Administrateur.notifications', compact('filtre', 'aujourdhui', 'hier', 'plusAncien'));
    }

    public function markAsRead(Notification $notification)
    {
        if ($notification->user_id === Auth::id()) {
            $notification->update(['lu' => true]);
        }

        return back()->with('success', 'Notification marquée comme lue.');
    }

    public function markAllAsRead()
    {
        Notification::where('user_id', Auth::id())
            ->where('lu', false)
            ->update(['lu' => true]);

        return back()->with('success', 'Toutes les notifications ont été marquées comme lues.');
    }
}
