<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $query = Loan::with('book');

        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        $notifications = $query
            ->whereNull('returned_at')
            ->where(function ($q) {
                $q->whereDate('due_date', '<', now())
                  ->orWhereBetween('due_date', [now(), now()->addDays(3)]);
            })
            ->orderBy('due_date')
            ->get()
            ->map(function ($loan) {
                return [
                    'message' => $loan->isOverdue()
                        ? "Peminjaman buku '{$loan->book->title}' terlambat dikembalikan sejak {$loan->due_date->format('d M Y')}"
                        : "Peminjaman buku '{$loan->book->title}' akan jatuh tempo pada {$loan->due_date->format('d M Y')}",
                    'type' => $loan->isOverdue() ? 'danger' : 'warning',
                    'loan' => $loan,
                ];
            });

        return view('notifications.index', compact('notifications'));
    }
}
