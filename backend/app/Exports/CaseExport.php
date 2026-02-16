<?php

namespace App\Exports;

use App\Models\CaseModel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CaseExport implements FromCollection, WithHeadings, WithMapping
{
    // 1. ดึงข้อมูลให้ครบทุกความสัมพันธ์
    public function collection()
    {
        return CaseModel::with(['animal', 'owner.user', 'veterinarian.user', 'treatment'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    // 2. จับคู่ข้อมูลลงคอลัมน์
    public function map($case): array
    {
        // แปลงสถานะ
        $statusStr = 'รอดำเนินการ';
        if ($case->status === 'in_progress') $statusStr = 'กำลังรักษา';
        if ($case->status === 'completed') $statusStr = 'รักษาเสร็จสิ้น';

        // 🩺 ค้นหาชื่อหมอ
        $vetName = '-';
        if ($case->veterinarian && $case->veterinarian->user) {
            $vetName = $case->veterinarian->user->name;
        } elseif ($case->treatment && $case->treatment->veterinarian && $case->treatment->veterinarian->user) {
            $vetName = $case->treatment->veterinarian->user->name;
        }

        return [
            $case->id,
            $case->created_at->format('Y-m-d H:i'),
            $case->owner ? $case->owner->farm_name : '-',
            $case->animal ? $case->animal->code : '-',
            $case->animal ? ($case->animal->type === 'cow' ? 'วัว' : 'กระบือ') : '-',
            $case->symptoms,
            $statusStr,
            $case->treatment ? $case->treatment->diagnosis : 'ยังไม่มีการวินิจฉัย',
            $case->treatment ? $case->treatment->treatment_details : '-', // ✅ ดึงข้อมูลวิธีรักษา (treatment_details)
            $case->treatment ? $case->treatment->medicine : '-',          // ✅ ดึงข้อมูลยาที่ใช้ (medicine)
            $vetName
        ];
    }

    // 3. หัวตาราง
    public function headings(): array
    {
        return [
            'รหัสเคส',
            'วันที่แจ้งป่วย',
            'ชื่อฟาร์ม',
            'เบอร์หูสัตว์',
            'ชนิดสัตว์',
            'อาการเบื้องต้น',
            'สถานะเคส',
            'การวินิจฉัยโรค',
            'รายละเอียดการรักษา', // ✅ แยกเป็นคอลัมน์ใหม่ให้สวยงาม
            'ยาที่ใช้',           // ✅ แยกเป็นคอลัมน์ใหม่ให้สวยงาม
            'สัตวแพทย์ผู้รักษา'
        ];
    }
}