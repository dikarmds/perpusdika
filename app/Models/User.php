<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Loan;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'nim',
        'email',
        'password',
        'role',
        'is_member',
        'phone',
        'address',
        'member_until',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_member' => 'boolean',
            'member_until' => 'datetime',
        ];
    }

    // Relationships
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function fines()
    {
        return $this->hasMany(Fine::class);
    }

    public function readingSessions()
    {
        return $this->hasMany(ReadingSession::class);
    }

    // Methods
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isStudent(): bool
    {
        return $this->role === 'student' || $this->role === 'mahasiswa';
    }

    public function canReadFullPDF(): bool
    {
        // Member atau admin bisa baca full
        return $this->is_member || $this->isAdmin();
    }

    public function getUnpaidFines()
    {
        return $this->fines()->where('status', 'unpaid')->get();
    }

    public function getTotalUnpaidFines(): int
    {
        return (int) $this->fines()
            ->where('status', 'unpaid')
            ->sum('amount');
    }
}
