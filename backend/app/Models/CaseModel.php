<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaseModel extends Model
{
    use HasFactory;

    protected $table = 'cases';

    // ✅ เพิ่ม 'images' เข้าไป
    protected $fillable = [
        'owner_id', 'animal_id', 'symptoms', 'contact_number', 
        'image', 'images', 'latitude', 'longitude', 'status', 'vet_id'
    ];

    // ✅ บอก Laravel ว่า images คือ Array
    protected $casts = [
        'images' => 'array', 
    ];

    // ✅ เพิ่มตัวแปรเสมือน image_urls เพื่อส่งไปให้ Frontend ใช้งาน
    protected $appends = ['image_url', 'image_urls'];

    // สำหรับรูประบบเก่า (รูปเดียว)
    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    // ✅ สำหรับระบบใหม่ (หลายรูป) จะ return ออกมาเป็น Array ของ URL
    public function getImageUrlsAttribute()
    {
        $urls = [];
        if (!empty($this->images)) {
            foreach ($this->images as $path) {
                $urls[] = asset('storage/' . $path);
            }
        } elseif (!empty($this->image)) {
            // ดึงรูปเก่ามาใส่ให้ด้วย (กันระบบพังสำหรับเคสเก่าๆ)
            $urls[] = asset('storage/' . $this->image);
        }
        return $urls;
    }

    public function owner() { return $this->belongsTo(Owner::class); }
    public function animal() { return $this->belongsTo(Animal::class); }
    public function veterinarian() { return $this->belongsTo(Veterinarian::class, 'vet_id'); }
    public function treatment() { return $this->hasOne(Treatment::class, 'case_id'); }
}