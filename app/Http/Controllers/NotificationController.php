<?php

namespace App\Http\Controllers;

use App\Models\Evidence;
use App\Models\Feedback;
use App\Models\SupportTicket;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $feedbacks = $user->isStudent()
            ? Feedback::where('student_id', $user->id)
                ->with('reviewer', 'evidence', 'competency')
                ->latest()
                ->paginate(12)
            : Feedback::where('reviewer_id', $user->id)
                ->with('student', 'evidence', 'competency')
                ->latest()
                ->paginate(12);

        $pendingQueue = $user->isReviewer()
            ? Evidence::where('validation_status', 'pending')->with('user')->latest()->take(10)->get()
            : collect();

        $openTickets = $user->isAdmin()
            ? SupportTicket::where('status', 'open')->latest()->take(10)->get()
            : collect();

        return view('pages.notifications.index', compact('user', 'feedbacks', 'pendingQueue', 'openTickets'));
    }

    public function markAllRead()
    {
        $user = Auth::user();

        if ($user->isStudent()) {
            Feedback::where('student_id', $user->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }

        return redirect()->route('notifications.index')->with('success', 'Seluruh notifikasi ditandai sudah dibaca.');
    }
}
