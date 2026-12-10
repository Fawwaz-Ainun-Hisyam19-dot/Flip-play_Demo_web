<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    /**
     * Kolom 'role' sengaja TIDAK dimasukkan ke $fillable
     * agar tidak dapat dimanipulasi lewat mass assignment saat register.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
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
        ];
    }

    /**
     * Identifier yang disimpan di dalam klaim 'sub' JWT.
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Custom claims tambahan pada payload JWT (menyimpan role pengguna).
     */
    public function getJWTCustomClaims(): array
    {
        return [
            'role' => $this->role ?? 'user',
        ];
    }

    /**
     * Relasi Many-to-Many: Satu Pengguna memiliki banyak Media dalam koleksi pribadinya.
     */
    public function media()
    {
        return $this->belongsToMany(Media::class, 'media_user')
                    ->withPivot('status')
                    ->withTimestamps();
    }

    /**
     * Relasi One-to-Many: Konten Media yang dibuat oleh Creator di Creator Studio.
     */
    public function createdMedia()
    {
        return $this->hasMany(Media::class, 'creator_id');
    }
}
