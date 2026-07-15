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

    public function hasPDF(): bool
    {
        return !is_null($this->file_path) && file_exists(storage_path('app/public/' . $this->file_path));
    }

    public function getPDFUrl(): ?string
    {
        return $this->hasPDF() ? asset('storage/' . $this->file_path) : null;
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