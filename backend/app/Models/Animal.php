<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Animal extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'code',
        'name',
        'type',
        'gender',
        'breed',
        'birth_date',
        'image',
        'status'
    ];

    // ความสัมพันธ์: สัตว์ 1 ตัว เป็นของ เจ้าของ 1 คน
    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }
    
    // แปลง URL รูปภาพให้เรียกใช้งานง่าย (Accessor)
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return null; // หรือใส่รูป default
    }
    
    // เพิ่ม field image_url เข้าไปใน JSON อัตโนมัติ
    protected $appends = ['image_url'];
}