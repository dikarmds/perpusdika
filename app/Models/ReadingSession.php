<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReadingSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'book_id',
        'pages_read',
        'current_page',
        'total_pages',
        'last_accessed_at',
    ];

    protected $casts = [
        'pages_read' => 'integer',
        'current_page' => 'integer',
        'total_pages' => 'integer',
        'last_accessed_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    // Methods
    public function canReadCurrentPage(int $page, bool $isMember): bool
    {
        // Members dapat baca semua page
        if ($isMember) {
            return true;
        }

        // Non-members hanya bisa baca sampai PREVIEW_PAGES
        return $page <= static::class::getPreviewPages();
    }

    public static function getPreviewPages(): int
    {
        return 5; // Configurable later
    }

    public function updatePageAccess(int $page, int $totalPages = null): void
    {
        $this->update([
            'current_page' => $page,
            'pages_read' => max($this->pages_read, $page),
            'total_pages' => $totalPages ?? $this->total_pages,
            'last_accessed_at' => now(),
        ]);
    }

    public function getReadingProgress(): float
    {
        if (!$this->total_pages) {
            return 0;
        }

        return round(($this->pages_read / $this->total_pages) * 100, 2);
    }
}
