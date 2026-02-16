<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Owner extends Model
{
    use HasFactory;

    // อนุญาตให้บันทึกข้อมูลเหล่านี้
    protected $fillable = [
        'user_id',
        'farm_name',
        'address',
        'phone'
    ];

    // ความสัมพันธ์: เจ้าของฟาร์ม 1 คน คือ User 1 คน
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}