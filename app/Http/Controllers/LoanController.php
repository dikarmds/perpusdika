<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use App\Models\Fine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    /**
     * Display all loans (admin) or user's loans
     */
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if ($user->isAdmin()) {
            // Admin sees all loans
            $loans = Loan::with('user', 'book')
                ->orderByDesc('loaned_at')
                ->paginate(15);
        } else {
            // Student sees only their loans
            $loans = $user->loans()
                ->with('book')
                ->orderByDesc('loaned_at')
                ->paginate(15);
        }

        return view('loans.index', compact('loans', 'user'));
    }

    /**
     * Show form to create loan (admin only)
     */
    public function create()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Hanya admin yang dapat membuat peminjaman.');
        }

        $students = User::where('role', 'student')
            ->orderBy('name')
            ->get();
        $books = Book::where('available', '>', 0)
            ->where('is_active', true)
            ->orderBy('title')
            ->get();

        return view('loans.create', compact('students', 'books'));
    }

    /**
     * Store loan (admin creates loan)
     */
    public function store(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'due_date' => 'required|date|after:today',
        ]);

        $book = Book::findOrFail($validated['book_id']);

        if ($book->available < 1) {
            return redirect()->back()
                ->withErrors(['book_id' => 'Stok buku tidak tersedia'])
                ->withInput();
        }

        Loan::create([
            'user_id' => $validated['user_id'],
            'book_id' => $validated['book_id'],
            'loaned_at' => now(),
            'due_date' => $validated['due_date'],
            'loan_fee' => Loan::LOAN_FEE,
        ]);

        $book->decrement('available');

        return redirect()->route('loans.index')
            ->with('success', 'Peminjaman berhasil dibuat!');
    }

    /**
     * Borrow book (student action)
     */
    public function borrow(Book $book)
    {
        if (!Auth::user()->isStudent()) {
            abort(403);
        }

        if (!$book->isAvailable()) {
            return redirect()->back()
                ->with('error', 'Buku tidak tersedia untuk dipinjam saat ini.');
        }

        // Check if user already has this book on active loan
        $existingLoan = Loan::where('user_id', Auth::id())
            ->where('book_id', $book->id)
            ->whereNull('returned_at')
            ->first();

        if ($existingLoan) {
            return redirect()->back()
                ->with('error', 'Anda sudah meminjam buku ini dan belum mengembalikannya.');
        }

        $loan = Loan::create([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
            'loaned_at' => now(),
            'due_date' => now()->addDays(7),
            'loan_fee' => Loan::LOAN_FEE,
        ]);

        $book->decrement('available');

        return redirect()->route('loans.index')
            ->with('success', 'Buku berhasil dipinjam! Batas pengembalian: ' . $loan->due_date->format('d-m-Y'));
    }

    /**
     * Show return form (admin)
     */
    public function returnForm()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $loans = Loan::with('user', 'book')
            ->whereNull('returned_at')
            ->orderBy('due_date')
            ->paginate(15);

        return view('loans.returns', compact('loans'));
    }

    /**
     * Return book (admin or user)
     */
    public function return(Loan $loan)
    {
        if ($loan->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        if ($loan->isReturned()) {
            return redirect()->back()
                ->with('error', 'Buku ini sudah dikembalikan sebelumnya.');
        }

        // Mark as returned
        $loan->update(['returned_at' => now()]);

        // Increase available copies
        $loan->book->increment('available');

        // Create or update overdue fine if applicable
        $loan->createOrUpdateFine();

        return redirect()->back()
            ->with('success', 'Buku berhasil dikembalikan!');
    }

    /**
     * Mark a loaned book as lost (admin)
     */
    public function markLost(Loan $loan)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        if ($loan->isReturned()) {
            return redirect()->back()
                ->with('error', 'Buku ini sudah dikembalikan atau sudah ditandai selesai.');
        }

        $loan->createLostFine();

        return redirect()->back()
            ->with('success', 'Buku ditandai hilang dan denda kehilangan telah dicatat.');
    }

    /**
     * Extend loan period (student)
     */
    public function extend(Loan $loan)
    {
        if ($loan->user_id !== Auth::id()) {
            abort(403);
        }

        if ($loan->isReturned()) {
            return redirect()->back()
                ->with('error', 'Buku ini sudah dikembalikan.');
        }

        if ($loan->isOverdue()) {
            return redirect()->back()
                ->with('error', 'Tidak dapat perpanjang buku yang sudah terlambat. Kembalikan terlebih dahulu.');
        }

        $loan->update([
            'due_date' => $loan->due_date->addDays(7),
        ]);

        return redirect()->back()
            ->with('success', 'Perpanjangan berhasil! Batas pengembalian baru: ' . $loan->due_date->format('d-m-Y'));
    }

    /**
     * Show loan details
     */
    public function show(Loan $loan)
    {
        if ($loan->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        return view('loans.show', compact('loan'));
    }
}
