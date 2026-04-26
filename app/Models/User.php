<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone_number',
        'password',
        'role',
        'otp_code',
        'is_verified',
        'pending_name',
        'pending_email',
        'pending_phone_number',
        'profile_otp_code',
        'profile_otp_expires_at',
        'assigned_office',
        'visitation_enabled',
        'is_core_admin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_verified' => 'boolean',
            'is_core_admin' => 'boolean',
            'profile_otp_expires_at' => 'datetime',
            'visitation_enabled' => 'boolean',
        ];
    }

    public function usersPosts()
    {
        return $this->hasMany(Post::class, 'user_id');
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class)->latest();
    }
    
    public function loginHistories()
    {
        return $this->hasMany(LoginHistory::class)->latest('logged_in_at');
    }
}