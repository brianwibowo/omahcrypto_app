<?php

namespace App\Models;

// Pastikan 2 'use' statement ini ada
use App\Models\Subscription;
use Illuminate\Database\Eloquent\Relations\HasMany;

use Illuminate\Contracts\Auth\MustVerifyEmail; // Ini mungkin ada, mungkin tidak
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Jika class Anda punya 'implements MustVerifyEmail', JANGAN DIHAPUS
class User extends Authenticatable // implements MustVerifyEmail 
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // 'role' yang kita tambahkan di migrasi
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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
        ];
    }


    // ======================================================
    // INI ADALAH FUNGSI KUNCINYA
    // Pastikan ini ada di dalam class User
    // ======================================================
    
    /**
     * Relasi satu-ke-banyak ke tabel Subscriptions.
     * Satu User bisa punya banyak Subscription.
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }
}