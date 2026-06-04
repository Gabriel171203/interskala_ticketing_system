<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isItSupport()) {
            // Dashboard IT Support
            $stats = [
                'total_tickets' => Ticket::count(),
                'open_tickets' => Ticket::where('status', 'open')->count(),
                'on_progress' => Ticket::where('status', 'on_progress')->count(),
                'resolved' => Ticket::where('status', 'resolved')->count(),
            ];

            // Latest tickets for preview
            $recent_tickets = Ticket::with('user', 'category')->latest()->take(5)->get();

            return view('dashboard', compact('stats', 'recent_tickets'));
        }

        // Dashboard Employee
        $stats = [
            'total_tickets' => $user->tickets()->count(),
            'open_tickets' => $user->tickets()->where('status', 'open')->count(),
            'on_progress' => $user->tickets()->where('status', 'on_progress')->count(),
            'resolved' => $user->tickets()->where('status', 'resolved')->count(),
        ];

        $recent_tickets = $user->tickets()->with('category')->latest()->take(5)->get();

        return view('dashboard', compact('stats', 'recent_tickets'));
    }
}
