<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Owner;
use App\Models\Veterinarian;
use App\Models\Animal;
use App\Models\CaseModel;
use App\Models\Treatment;

// ✅ เรียกใช้งานแพ็กเกจ Excel
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AnimalExport;
use App\Exports\CaseExport; // ✅ เพิ่มบรรทัดนี้เข้ามาครับ!

class AdminController extends Controller
{
    // 📊 ดึงสถิติภาพรวมสำหรับ Dashboard (พร้อมตัวกรอง วัน/เดือน/ปี)
    public function getStats(\Illuminate\Http\Request $request)
    {
        $user = auth('api')->user();
        if ($user->role !== 'admin') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $period = $request->query('period', 'all'); // รับค่าตัวกรองเวลา (ค่าเริ่มต้นคือ all)
        
        // สร้าง Query สำหรับตารางการรักษา
        $treatmentQuery = \App\Models\Treatment::query();

        // กรองข้อมูลตามระยะเวลาที่แอดมินเลือก
        if ($period === 'day') {
            $treatmentQuery->whereDate('created_at', \Carbon\Carbon::today());
        } elseif ($period === 'month') {
            $treatmentQuery->whereMonth('created_at', \Carbon\Carbon::now()->month)
                           ->whereYear('created_at', \Carbon\Carbon::now()->year);
        } elseif ($period === 'year') {
            $treatmentQuery->whereYear('created_at', \Carbon\Carbon::now()->year);
        }

        // ดึงสถิติโรคตามช่วงเวลาที่กรองแล้ว
        $diseases = $treatmentQuery->selectRaw('diagnosis, count(*) as count')
                        ->groupBy('diagnosis')
                        ->orderByDesc('count')
                        ->limit(10)
                        ->get();

        return response()->json([
            'total_users' => \App\Models\User::where('role', '!=', 'admin')->count(),
            'total_farms' => \App\Models\Owner::count(),
            'total_vets' => \App\Models\Veterinarian::count(),
            'total_animals' => \App\Models\Animal::count(),
            'total_cases' => \App\Models\CaseModel::count(),
            'completed_cases' => \App\Models\CaseModel::where('status', 'completed')->count(),
            
            // 🦠 สถิติโรคระบาดที่ถูกกรองตามเวลาแล้ว
            'diseases' => $diseases
        ]);
    }

    // 👥 ดึงรายชื่อผู้ใช้งานทั้งหมด
    public function getUsers()
    {
        $user = auth('api')->user();
        if ($user->role !== 'admin') return response()->json(['error' => 'Unauthorized'], 403);

        $users = \App\Models\User::with(['owner', 'veterinarian'])
            ->where('role', '!=', 'admin')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($users);
    }

    // 🗑️ ลบผู้ใช้งาน
    public function deleteUser($id)
    {
        $user = auth('api')->user();
        if ($user->role !== 'admin') return response()->json(['error' => 'Unauthorized'], 403);

        $targetUser = \App\Models\User::find($id);
        if (!$targetUser) return response()->json(['error' => 'ไม่พบผู้ใช้งาน'], 404);
        
        if ($targetUser->role === 'admin') {
            return response()->json(['error' => 'ไม่สามารถลบบัญชีผู้ดูแลระบบได้'], 403);
        }

        $targetUser->delete();
        return response()->json(['message' => 'ลบบัญชีผู้ใช้งานสำเร็จ']);
    }

    // ➕ Admin เพิ่มบัญชีสัตวแพทย์
    public function createVet(Request $request)
    {
        $admin = auth('api')->user();
        if ($admin->role !== 'admin') return response()->json(['error' => 'Unauthorized'], 403);

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'license_number' => 'required|string|max:255'
        ]);

        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => 'vet',
        ]);

        \App\Models\Veterinarian::create([
            'user_id' => $user->id,
            'license_number' => $request->license_number,
        ]);

        $user->load('veterinarian');

        return response()->json(['message' => 'เพิ่มบัญชีสัตวแพทย์สำเร็จ', 'user' => $user], 201);
    }

    // ✏️ แอดมินแก้ไขข้อมูลผู้ใช้งาน (พร้อมระบบรีเซ็ตรหัสผ่าน)
    public function updateUser(Request $request, $id)
    {
        $admin = auth('api')->user();
        if ($admin->role !== 'admin') return response()->json(['error' => 'Unauthorized'], 403);

        $targetUser = \App\Models\User::find($id);
        if (!$targetUser) return response()->json(['error' => 'ไม่พบผู้ใช้งาน'], 404);

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6', // 🔑 อนุญาตให้รหัสผ่านว่างได้
        ]);

        if ($validator->fails()) return response()->json($validator->errors(), 422);

        // 1. อัปเดตข้อมูลทั่วไป
        $targetUser->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // 2. 🔑 ถ้าระบุรหัสผ่านใหม่มาด้วย ให้อัปเดตรหัสผ่านทันที
        if ($request->filled('password')) {
            $targetUser->update([
                'password' => \Illuminate\Support\Facades\Hash::make($request->password)
            ]);
        }

        // 3. อัปเดตข้อมูลเฉพาะบทบาท
        if ($targetUser->role === 'owner') {
            $owner = \App\Models\Owner::where('user_id', $id)->first();
            if ($owner) {
                $owner->update([
                    'farm_name' => $request->farm_name,
                    'address' => $request->address,
                ]);
            }
        } elseif ($targetUser->role === 'vet') {
            $vet = \App\Models\Veterinarian::where('user_id', $id)->first();
            if ($vet) {
                $vet->update([
                    'license_number' => $request->license_number,
                ]);
            }
        }

        $targetUser->load(['owner', 'veterinarian']);

        return response()->json(['message' => 'อัปเดตข้อมูลสำเร็จ', 'user' => $targetUser]);
    }

    // 🐄 ดึงข้อมูลสัตว์ทั้งหมดในระบบ (พร้อมชื่อเจ้าของ)
    public function getAllAnimals()
    {
        $user = auth('api')->user();
        if ($user->role !== 'admin') return response()->json(['error' => 'Unauthorized'], 403);

        $animals = \App\Models\Animal::with('owner.user')
            ->orderBy('created_at', 'desc')
            ->get();
        return response()->json($animals);
    }

    // 🚨 ดึงข้อมูลเคสการรักษาทั้งหมดในระบบ
    public function getAllCases()
    {
        $user = auth('api')->user();
        if ($user->role !== 'admin') return response()->json(['error' => 'Unauthorized'], 403);

        $cases = \App\Models\CaseModel::with(['animal', 'owner.user', 'veterinarian.user', 'treatment'])
            ->orderBy('created_at', 'desc')
            ->get();
        return response()->json($cases);
    }

    // 📊 ฟังก์ชันดาวน์โหลดรายงาน Excel (ข้อมูลสัตว์)
    public function exportAnimals()
    {
        $user = auth('api')->user();
        if ($user->role !== 'admin') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return Excel::download(new AnimalExport, 'animal_report.xlsx');
    }

    // 🏥 ฟังก์ชันดาวน์โหลดรายงานประวัติการรักษาทั้งหมด (เคสทั้งหมด)
    public function exportCases()
    {
        $user = auth('api')->user();
        if ($user->role !== 'admin') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return Excel::download(new CaseExport, 'cases_report.xlsx');
    }
}