<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'package_id',
        'user_form_data',
        'proof_of_payment_url',
        'status',
        'subscription_start_date',
        'subscription_end_date',
        'admin_has_added_to_discord',
        'is_mentoring',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'user_form_data' => 'array', // <-- INI KUNCINYA
    ];

    /**
     * Dapatkan user yang memiliki langganan ini.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Dapatkan paket yang terkait dengan langganan ini.
     */
    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}