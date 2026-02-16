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
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email', // ✅ เปลี่ยนจาก 'phone' เป็น 'email'
        'password',
        'role', // ✅ รองรับสิทธิ์ admin, vet, owner
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected $casts = [
        'password' => 'hashed',
    ];

    // --- JWT Methods (ต้องมีสำหรับการล็อกอิน) ---
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [
            'role' => $this->role, 
        ];
    }

    // --- Relationships ---
    public function owner()
    {
        return $this->hasOne(Owner::class);
    }

    public function veterinarian()
    {
        return $this->hasOne(Veterinarian::class);
    }
}