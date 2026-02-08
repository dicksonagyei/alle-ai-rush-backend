<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'email',
        'password',
        'google_id',
        'phone',
        'phone_verified_at',
        'referral_code',
        'stripe_customer_id',
        'primary_payment_method_id',
        'last_ip',
        'role',
        'extra_spin_credits',
        'referral_rewarded_groups',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'phone_verified_at' => 'datetime',
    ];

    public function spins()
    {
        return $this->hasMany(Spin::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function referralsMade()
    {
        return $this->hasMany(Referral::class, 'referrer_user_id');
    }

    public function referralsReceived()
    {
        return $this->hasMany(Referral::class, 'referred_user_id');
    }
}
