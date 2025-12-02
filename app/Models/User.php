<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'profile_picture',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Perbaikan: gunakan properti $casts, bukan method
    protected $casts = [
        'email_verified_at' => 'datetime',
        // 'password' => 'hashed', // opsional tergantung versi Laravel
    ];

    // Helper: dapatkan URL avatar (default jika kosong)
    public function getAvatarUrlAttribute()
    {
        if ($this->profile_picture) {
            return asset('storage/' . $this->profile_picture);
        }
        // default avatar — letakkan file public/images/default-avatar.svg
        return asset('images/default-avatar.svg');
    }
}
