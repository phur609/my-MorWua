<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Veterinarian extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'license_number',
        'specialization'
    ];

    // ความสัมพันธ์: สัตวแพทย์ 1 คน คือ User 1 คน
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}