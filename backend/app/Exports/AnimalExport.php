<?php

namespace App\Exports;

use App\Models\Animal;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AnimalExport implements FromCollection, WithHeadings, WithMapping
{
    // 1. ดึงข้อมูลสัตว์ พร้อมข้อมูลเจ้าของฟาร์ม
    public function collection()
    {
        return Animal::with('owner')->get();
    }

    // 2. จับคู่ข้อมูลลงคอลัมน์ Excel
    public function map($animal): array
    {
        return [
            $animal->code,
            $animal->name ?? '-',
            $animal->type === 'cow' ? 'วัว' : 'กระบือ',
            $animal->gender === 'male' ? 'ตัวผู้' : 'ตัวเมีย',
            $animal->owner ? $animal->owner->farm_name : 'ไม่ระบุ',
            $animal->status === 'healthy' ? 'ปกติ' : 'ป่วย',
            $animal->created_at->format('Y-m-d')
        ];
    }

    // 3. ตั้งชื่อหัวตาราง (แถวบนสุด)
    public function headings(): array
    {
        return ['เบอร์หู', 'ชื่อ', 'ชนิด', 'เพศ', 'ชื่อฟาร์ม', 'สถานะ', 'วันที่ลงทะเบียน'];
    }
}