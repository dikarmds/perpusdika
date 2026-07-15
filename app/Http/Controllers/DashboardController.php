<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use App\Models\Fine;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        } else {
            return $this->studentDashboard();
        }
    }

    /**
     * Admin Dashboard - Overview with statistics and charts
     */
    private function adminDashboard()
    {
        // Basic Statistics
        $totalBooks = Book::where('is_active', true)->count();
        $totalStudents = User::where('role', 'student')->count();
        $totalActiveLoans = Loan::whereNull('returned_at')->count();
        $totalOverdueLoans = Loan::whereNull('returned_at')
            ->whereDate('due_date', '<', now())
            ->count();

        // Fines Statistics
        $totalUnpaidFines = Fine::where('status', 'unpaid')->sum('amount');
        $totalPaidFines = Fine::where('status', 'paid')->sum('amount');

        // Recent Loans
        $recentLoans = Loan::with('user', 'book')
            ->latest()
            ->limit(10)
            ->get();

        // Most Borrowed Books
        $mostBorrowedBooks = Book::withCount('loans')
            ->orderByDesc('loans_count')
            ->limit(5)
            ->get();

        // Overdue Books
        $overdueLoans = Loan::with('user', 'book')
            ->whereNull('returned_at')
            ->whereDate('due_date', '<', now())
            ->orderBy('due_date')
            ->limit(10)
            ->get();

        // Loan trends data (last 30 days)
        $loanTrends = $this->getLoanTrends();

        // Members vs Non-members
        $memberStats = [
            'members' => User::where('is_member', true)->count(),
            'non_members' => User::where('is_member', false)->where('role', 'student')->count(),
        ];

        return view('dashboard.admin', compact(
            'totalBooks',
            'totalStudents',
            'totalActiveLoans',
            'totalOverdueLoans',
            'totalUnpaidFines',
            'totalPaidFines',
            'recentLoans',
            'mostBorrowedBooks',
            'overdueLoans',
            'loanTrends',
            'memberStats'
        ));
    }

    /**
     * Student Dashboard - Personal loans, fines, and reading progress
     */
    private function studentDashboard()
    {
        $user = Auth::user();

        // User's Loans
        $activeLoans = $user->loans()
            ->with('book')
            ->whereNull('returned_at')
            ->get();

        $dueSoon = $activeLoans->filter(function ($loan) {
            $daysUntilDue = $loan->daysUntilDue();
            return $daysUntilDue > 0 && $daysUntilDue <= 3;
        });

        $overdue = $activeLoans->filter(function ($loan) {
            return $loan->isOverdue();
        });

        // Recent Loan History
        $recentLoans = $user->loans()
            ->with('book')
            ->latest()
            ->limit(5)
            ->get();

        // Fines Information
        $unpaidFines = $user->getUnpaidFines();
        $totalUnpaidFines = $user->getTotalUnpaidFines();

        // Reading Activity
        $readingHistory = $user->readingSessions()
            ->with('book')
            ->latest()
            ->limit(5)
            ->get();

        // Membership Status
        $isMember = $user->is_member;
        $memberUntil = $user->member_until;

        // Statistics
        $stats = [
            'total_books_borrowed' => $user->loans()->count(),
            'total_fines_paid' => (int) $user->fines()->where('status', 'paid')->sum('amount'),
            'comments_made' => $user->comments()->count(),
        ];

        return view('dashboard.student', compact(
            'user',
            'activeLoans',
            'dueSoon',
            'overdue',
            'recentLoans',
            'unpaidFines',
            'totalUnpaidFines',
            'readingHistory',
            'isMember',
            'memberUntil',
            'stats'
        ));
    }

    /**
     * Get loan trends for last 30 days (for chart.js)
     */
    private function getLoanTrends(): array
    {
        $trends = Loan::selectRaw('DATE(loaned_at) as date, COUNT(*) as count')
            ->where('loaned_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $dates = [];
        $counts = [];

        foreach ($trends as $trend) {
            $dates[] = date('d M', strtotime($trend->date));
            $counts[] = $trend->count;
        }

        return [
            'labels' => $dates,
            'data' => $counts,
        ];
    }
}
