<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Store a newly created comment in storage.
     */
    public function store(Request $request, Book $book)
    {
        $validated = $request->validate([
            'content' => 'required|string|min:5|max:1000',
            'rating' => 'nullable|integer|between:1,5',
        ]);

        $comment = Comment::create([
            'book_id' => $book->id,
            'user_id' => auth()->id(),
            'content' => $validated['content'],
            'rating' => $validated['rating'] ?? null,
        ]);

        return redirect()->route('books.show', $book)
            ->with('success', 'Komentar berhasil ditambahkan!');
    }

    /**
     * Remove the specified comment from storage (admin only)
     */
    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);

        $bookId = $comment->book_id;
        $comment->delete();

        return redirect()->route('books.show', $bookId)
            ->with('success', 'Komentar berhasil dihapus!');
    }

    /**
     * Update comment (admin can update any, user can update their own)
     */
    public function update(Request $request, Comment $comment)
    {
        $this->authorize('update', $comment);

        $validated = $request->validate([
            'content' => 'required|string|min:5|max:1000',
            'rating' => 'nullable|integer|between:1,5',
        ]);

        $comment->update($validated);

        return redirect()->route('books.show', $comment->book_id)
            ->with('success', 'Komentar berhasil diperbarui!');
    }
}
