<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ReadingSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /**
     * Display all books
     */
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $query = Book::where('is_active', true);

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%")
                ->orWhere('author', 'like', "%{$search}%")
                ->orWhere('isbn', 'like', "%{$search}%");
        }

        // Filter
        if ($request->has('status') && $request->status === 'available') {
            $query->where('available', '>', 0);
        }

        $books = $query->orderBy('title')->paginate(12);

        return view('books.index', compact('books'));
    }

    /**
     * Show form to create book (admin)
     */
    public function create()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        return view('books.create');
    }

    /**
     * Store book (admin)
     */
    public function store(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'year' => 'nullable|integer|min:1900|max:' . now()->year,
            'isbn' => 'nullable|unique:books|string|max:20',
            'description' => 'nullable|string|max:1000',
            'copies' => 'required|integer|min:1',
            'file' => 'nullable|file|mimes:pdf|max:50000', // 50MB
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('books/pdfs', 'public');
        }

        Book::create([
            'title' => $validated['title'],
            'author' => $validated['author'],
            'publisher' => $validated['publisher'] ?? null,
            'year' => $validated['year'] ?? null,
            'isbn' => $validated['isbn'] ?? null,
            'description' => $validated['description'] ?? null,
            'copies' => $validated['copies'],
            'available' => $validated['copies'],
            'file_path' => $filePath,
            'is_active' => true,
        ]);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Show book detail with comments and PDF viewer
     */
    public function show(Book $book)
    {
        if (!$book->is_active && !Auth::user()?->isAdmin()) {
            abort(404);
        }

        $comments = $book->comments()
            ->with('user')
            ->latest()
            ->paginate(10);

        $isAvailable = $book->isAvailable();
        $userLoan = null;
        $readingSession = null;

        if (Auth::check()) {
            $userLoan = $book->loans()
                ->where('user_id', Auth::id())
                ->whereNull('returned_at')
                ->first();

            $readingSession = ReadingSession::where('user_id', Auth::id())
                ->where('book_id', $book->id)
                ->first();
        }

        $canReadPDF = Auth::check() && ($book->hasPDF() && ($userLoan || Auth::user()->isAdmin()));

        return view('books.show', compact('book', 'comments', 'isAvailable', 'userLoan', 'canReadPDF', 'readingSession'));
    }

    /**
     * Show PDF viewer (with premium access logic)
     */
    public function viewPDF(Book $book)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (!$book->hasPDF()) {
            abort(404, 'PDF tidak tersedia untuk buku ini.');
        }

        // Check if user can access PDF
        $userLoan = $book->loans()
            ->where('user_id', Auth::id())
            ->whereNull('returned_at')
            ->first();

        if (!$userLoan && !Auth::user()->isAdmin()) {
            abort(403, 'Anda harus meminjam buku ini terlebih dahulu untuk melihat PDF.');
        }

        $pdfUrl = $book->getPDFUrl();
        $readingSession = ReadingSession::firstOrCreate(
            ['user_id' => Auth::id(), 'book_id' => $book->id],
            ['last_accessed_at' => now()]
        );

        return view('books.pdf-viewer', compact('book', 'pdfUrl', 'readingSession'));
    }

    /**
     * Update reading progress (AJAX)
     */
    public function updateReadingProgress(Request $request, Book $book)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'current_page' => 'required|integer|min:0',
            'total_pages' => 'nullable|integer|min:0',
        ]);

        $user = Auth::user();
        $canRead = $user->canReadFullPDF() || $validated['current_page'] <= 5;

        if (!$canRead) {
            return response()->json([
                'error' => 'Akses terbatas',
                'message' => 'Upgrade membership untuk membaca halaman lebih dari 5'
            ], 403);
        }

        $session = ReadingSession::updateOrCreate(
            ['user_id' => $user->id, 'book_id' => $book->id],
            [
                'current_page' => $validated['current_page'],
                'pages_read' => max($request->input('pages_read', 0), $validated['current_page']),
                'total_pages' => $validated['total_pages'],
                'last_accessed_at' => now(),
            ]
        );

        return response()->json([
            'success' => true,
            'progress' => $session->getReadingProgress(),
        ]);
    }

    /**
     * Show edit form (admin)
     */
    public function edit(Book $book)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        return view('books.edit', compact('book'));
    }

    /**
     * Update book (admin)
     */
    public function update(Request $request, Book $book)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'year' => 'nullable|integer|min:1900|max:' . now()->year,
            'isbn' => 'nullable|unique:books,isbn,' . $book->id . '|string|max:20',
            'description' => 'nullable|string|max:1000',
            'copies' => 'required|integer|min:1',
            'file' => 'nullable|file|mimes:pdf|max:50000',
            'is_active' => 'boolean',
        ]);

        $copyDifference = $validated['copies'] - $book->copies;
        $newAvailable = $book->available + $copyDifference;

        $data = [
            'title' => $validated['title'],
            'author' => $validated['author'],
            'publisher' => $validated['publisher'],
            'year' => $validated['year'],
            'isbn' => $validated['isbn'],
            'description' => $validated['description'],
            'copies' => $validated['copies'],
            'available' => max(0, $newAvailable),
            'is_active' => $validated['is_active'] ?? true,
        ];

        if ($request->hasFile('file')) {
            // Delete old file if exists
            if ($book->file_path) {
                Storage::disk('public')->delete($book->file_path);
            }
            $data['file_path'] = $request->file('file')->store('books/pdfs', 'public');
        }

        $book->update($data);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil diperbarui!');
    }

    /**
     * Delete book (admin)
     */
    public function destroy(Book $book)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        if ($book->file_path) {
            Storage::disk('public')->delete($book->file_path);
        }

        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil dihapus!');
    }
}
