<?php

namespace App\Models;

use App\Models\Fine;
use App\Models\FineRate;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    public const LOAN_FEE = 10000;
    public const OVERDUE_FINE_PER_DAY = 2000;
    public const LOST_BOOK_FINE = 100000;

    protected $fillable = [
        'user_id',
        'book_id',
        'loaned_at',
        'due_date',
        'returned_at',
        'fine',
        'loan_fee',
    ];

    protected $casts = [
        'loaned_at' => 'datetime',
        'due_date' => 'date',
        'returned_at' => 'datetime',
        'loan_fee' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function fines()
    {
        return $this->hasMany(Fine::class);
    }

    public function isReturned(): bool
    {
        return ! is_null($this->returned_at);
    }

    public function isOverdue(): bool
    {
        if ($this->isReturned()) {
            return $this->returned_at->isAfter($this->due_date);
        }

        return now()->isAfter($this->due_date);
    }

    public function overdueDays(): int
    {
        if ($this->isReturned()) {
            return max(0, $this->returned_at->diffInDays($this->due_date, false));
        }

        return max(0, now()->diffInDays($this->due_date, false));
    }

    /**
     * Calculate fine amount based on overdue days and fine rate
     * Uses configurable fine rates from FineRate model
     */
    public function calculateFineAmount(): int
    {
        if (!$this->isOverdue()) {
            return 0;
        }

        $fineRate = FineRate::where('is_active', true)->first();
        $amountPerDay = $fineRate ? $fineRate->amount_per_day : self::OVERDUE_FINE_PER_DAY;
        $days = $this->overdueDays();
        $amount = $days * $amountPerDay;

        if ($fineRate && $fineRate->max_fine) {
            $amount = min($amount, $fineRate->max_fine);
        }

        return $amount;
    }

    /**
     * Create or update fine for this loan (called when returning late)
     */
    public function createOrUpdateFine(): void
    {
        $amount = $this->calculateFineAmount();
        $this->update(['fine' => $amount]);

        if ($amount > 0) {
            Fine::updateOrCreate(
                ['loan_id' => $this->id],
                [
                    'user_id' => $this->user_id,
                    'amount' => $amount,
                    'overdue_days' => $this->overdueDays(),
                    'reason' => 'overdue',
                    'status' => 'unpaid',
                ]
            );
        }
    }

    public function createLostFine(): void
    {
        if ($this->isReturned()) {
            return;
        }

        $this->update([
            'returned_at' => now(),
            'fine' => self::LOST_BOOK_FINE,
        ]);

        Fine::create([
            'loan_id' => $this->id,
            'user_id' => $this->user_id,
            'amount' => self::LOST_BOOK_FINE,
            'overdue_days' => 0,
            'reason' => 'lost',
            'status' => 'unpaid',
        ]);

    }

    public function fineAmount(): int
    {
        return $this->fine ?? $this->calculateFineAmount();
    }

    /**
     * Days until due date (0 if less than 1 day remaining).
     * Always return an integer (0,1,2,..). If already past due, returns 0.
     */
    public function daysUntilDue(): int
    {
        // Compare by date (start of day) so partial days are not shown as decimals
        $now = now()->startOfDay();
        $due = $this->due_date instanceof \Carbon\Carbon ? $this->due_date->copy()->startOfDay() : \Carbon\Carbon::parse($this->due_date)->startOfDay();

        if ($now->greaterThan($due)) {
            return 0;
        }

        return (int) $now->diffInDays($due);
    }
}
