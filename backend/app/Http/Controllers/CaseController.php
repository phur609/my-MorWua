<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CaseModel;
use App\Models\Treatment;
use Illuminate\Support\Facades\Validator;

class CaseController extends Controller
{
    // ==========================================
    // 🚜 ส่วนของเกษตรกร (Owner)
    // ==========================================

    // ➕ เกษตรกรแจ้งสัตว์ป่วย (รองรับอัปโหลดหลายรูป)
    public function store(Request $request)
    {
        $user = auth('api')->user();
        if ($user->role !== 'owner') return response()->json(['error' => 'Unauthorized'], 403);

        $validator = Validator::make($request->all(), [
            'animal_id' => 'required|exists:animals,id',
            'symptoms' => 'required|string',
            'contact_number' => 'required|string|max:20',
            'images.*' => 'nullable|image|max:5120', // ✅ ตรวจสอบไฟล์รูปภาพทีละไฟล์ (สูงสุดไฟล์ละ 5MB)
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        if ($validator->fails()) return response()->json($validator->errors(), 422);

        // ✅ ระบบจัดการรับรูปภาพหลายรูป
        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                // วนลูปเซฟทีละรูป แล้วเก็บ Path ลง Array
                $imagePaths[] = $file->store('cases', 'public');
            }
        }

        $case = CaseModel::create([
            'owner_id' => $user->owner->id,
            'animal_id' => $request->animal_id,
            'symptoms' => $request->symptoms,
            'contact_number' => $request->contact_number,
            'images' => empty($imagePaths) ? null : $imagePaths, // ✅ บันทึกเป็น JSON Array
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'status' => 'pending'
        ]);

        // เปลี่ยนสถานะวัวเป็น "ป่วย"
        $animal = \App\Models\Animal::find($request->animal_id);
        if($animal) {
            $animal->update(['status' => 'sick']);
        }

        return response()->json(['message' => 'แจ้งสัตว์ป่วยสำเร็จ!', 'data' => $case], 201);
    }

    // 📋 ดูรายการแจ้งป่วยของตัวเอง (History)
    public function myCases()
    {
        $user = auth('api')->user();
        
        $cases = CaseModel::with(['animal', 'veterinarian.user', 'treatment']) 
                    ->where('owner_id', $user->owner->id)
                    ->orderBy('created_at', 'desc')
                    ->get();

        return response()->json($cases);
    }

    // ==========================================
    // 🩺 ส่วนของสัตวแพทย์ (Veterinarian)
    // ==========================================

    // 1. ดูรายการเคสที่รอการรักษา (Status = pending)
    public function getPendingCases()
    {
        $user = auth('api')->user();
        if ($user->role !== 'vet') return response()->json(['error' => 'Unauthorized'], 403);

        $cases = CaseModel::with(['animal', 'owner.user'])
                    ->where('status', 'pending')
                    ->orderBy('created_at', 'asc')
                    ->get();

        return response()->json($cases);
    }

    // 2. ดูงานที่หมอกำลังรักษาอยู่ (Status = in_progress)
    public function getMyTasks()
    {
        $user = auth('api')->user();
        if ($user->role !== 'vet') return response()->json(['error' => 'Unauthorized'], 403);

        $cases = CaseModel::with(['animal', 'owner.user'])
                    ->where('status', 'in_progress')
                    ->where('vet_id', $user->veterinarian->id)
                    ->orderBy('updated_at', 'desc')
                    ->get();

        return response()->json($cases);
    }

    // 3. กดรับงาน
    public function acceptCase($id)
    {
        $user = auth('api')->user();
        if ($user->role !== 'vet') return response()->json(['error' => 'Unauthorized'], 403);

        $case = CaseModel::find($id);
        if (!$case) return response()->json(['error' => 'ไม่พบข้อมูลเคส'], 404);

        if ($case->status !== 'pending') {
            return response()->json(['error' => 'เคสนี้ถูกรับไปแล้วหรือยกเลิกไปแล้ว'], 400);
        }

        $case->update([
            'status' => 'in_progress',
            'vet_id' => $user->veterinarian->id
        ]);

        return response()->json(['message' => 'รับงานสำเร็จ กำลังดำเนินการรักษา', 'data' => $case]);
    }

    // 4. บันทึกผลการรักษาและปิดงาน
    public function finishCase(Request $request, $id)
    {
        $user = auth('api')->user();
        if ($user->role !== 'vet') return response()->json(['error' => 'Unauthorized'], 403);

        $case = CaseModel::find($id);
        if (!$case) return response()->json(['error' => 'ไม่พบข้อมูลเคส'], 404);

        $request->validate([
            'diagnosis' => 'required|string',
            'treatment_details' => 'required|string',
        ]);

        Treatment::create([
            'case_id' => $case->id,
            'vet_id' => $user->veterinarian->id,
            'vet_phone' => $request->vet_phone,
            'diagnosis' => $request->diagnosis,
            'treatment_details' => $request->treatment_details,
            'medicine' => $request->medicine,
            'price' => $request->price,
            'next_appointment' => $request->next_appointment
        ]);

        $case->update(['status' => 'completed']);

        // เปลี่ยนสถานะวัวกลับเป็น "ปกติ (healthy)"
        if($case->animal) {
            $case->animal->update(['status' => 'healthy']);
        }

        return response()->json(['message' => 'บันทึกผลการรักษาเรียบร้อยแล้ว']);
    }

    // 📁 5. หมอเรียกดูประวัติการรักษาของตัวเอง (ที่เสร็จสิ้นแล้ว)
    public function getVetHistory()
    {
        $user = auth('api')->user();
        if ($user->role !== 'vet') return response()->json(['error' => 'Unauthorized'], 403);

        $vet = \App\Models\Veterinarian::where('user_id', $user->id)->first();
        if (!$vet) return response()->json(['error' => 'ไม่พบข้อมูลสัตวแพทย์'], 404);

        // ✅ แก้ไขจาก veterinarian_id เป็น vet_id ให้ตรงกับ Database ของคุณ
        $cases = CaseModel::with(['animal', 'owner.user'])
            ->where('vet_id', $vet->id)
            ->where('status', 'completed')
            ->orderBy('updated_at', 'desc')
            ->get();

        foreach ($cases as $case) {
            $case->treatment = Treatment::where('case_id', $case->id)->first();
        }

        return response()->json($cases);
    }
}