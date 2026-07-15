<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'publisher',
        'year',
        'copies',
        'available',
        'file_path',
        'cover_path',
        'book_type',
        'description',
        'isbn',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'copies' => 'integer',
        'available' => 'integer',
        'year' => 'integer',
    ];

    // Constants for premium access
    const PREVIEW_PAGES = 5; // Non-members can read first 5 pages

    // Relationships
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)
            ->latest()
            ->with('user');
    }

    public function readingSessions()
    {
        return $this->hasMany(ReadingSession::class);
    }

    // Methods
    public function isAvailable(): bool
    {
        return $this->available > 0 && $this->is_active;
    }

    public function getGenreLabelAttribute(): string
    {
        $text = strtolower(($this->title ?? '') . ' ' . ($this->description ?? '') . ' ' . ($this->author ?? ''));

        $genres = [
            'Fiksi' => ['novel', 'cerita', 'fantasi', 'misteri', 'thriller', 'romance', 'romantis', 'petualangan', 'drama', 'horror'],
            'Sejarah' => ['sejarah', 'history', 'histori'],
            'Sains & Teknologi' => ['sains', 'science', 'teknologi', 'komputer', 'programming', 'coding', 'ai', 'data'],
            'Bisnis & Ekonomi' => ['bisnis', 'ekonomi', 'manajemen', 'keuangan', 'marketing'],
            'Pengembangan Diri' => ['motivasi', 'self', 'development', 'psikologi', 'mental', 'pengembangan'],
            'Agama' => ['agama', 'islam', 'kristen', 'budha', 'hindu', 'tafsir', 'doa'],
            'Pendidikan' => ['pendidikan', 'education', 'belajar', 'pelajaran'],
            'Anak' => ['anak', 'children', 'kids'],
        ];

        foreach ($genres as $label => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($text, $keyword)) {
                    return $label;
                }
            }
        }

        return 'Umum';
    }

    public function hasPDF(): bool
    {
        return !is_null($this->file_path) && file_exists(storage_path('app/public/' . $this->file_path));
    }

    public function hasCover(): bool
    {
        return !is_null($this->cover_path) && file_exists(storage_path('app/public/' . $this->cover_path));
    }

    public function getCoverUrl(): ?string
    {
        return $this->hasCover() ? '/storage/' . ltrim($this->cover_path, '/') : null;
    }

    public function getPDFUrl(): ?string
    {
        return $this->hasPDF() ? asset('storage/' . $this->file_path) : null;
    }

    public function isEbook(): bool
    {
        return $this->book_type === 'ebook' || $this->hasPDF();
    }

    public function getTypeLabel(): string
    {
        return $this->isEbook() ? 'Ebook' : 'Buku';
    }

    public function getAverageRating(): float
    {
        return round($this->comments()->whereNotNull('rating')->avg('rating'), 1);
    }

    public function getTotalLoans(): int
    {
        return $this->loans()->count();
    }

    public function getActiveLoanCount(): int
    {
        return $this->loans()
            ->whereNull('returned_at')
            ->count();
    }
}