<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FineRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'amount_per_day',
        'max_fine',
        'description',
        'is_active',
    ];

    protected $casts = [
        'amount_per_day' => 'integer',
        'max_fine' => 'integer',
        'is_active' => 'boolean',
    ];

    // Methods
    public function getFormattedAmountPerDay(): string
    {
        return 'Rp ' . number_format($this->amount_per_day, 0, ',', '.');
    }

    public function getFormattedMaxFine(): string
    {
        if (!$this->max_fine) {
            return 'Tidak ada batasan';
        }
        return 'Rp ' . number_format($this->max_fine, 0, ',', '.');
    }
}
