<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User; // ✅ เพิ่มการนำเข้า Model User

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        // ✅ บรรทัดนี้แหละครับที่บอกให้ VS Code รู้ว่า $user คือ Model นำไป save() ได้ ขีดแดงจะหายไป
        /** @var \App\Models\User $user */
        $user = auth('api')->user();

        // 1. ตรวจสอบข้อมูลพื้นฐาน
        $rules = [
            'name' => 'required|string|max:255',
            'password' => 'nullable|string|min:6' // รหัสผ่านไม่บังคับกรอก
        ];

        // 2. ถ้าเป็นเกษตรกร ให้ตรวจสอบข้อมูลฟาร์มด้วย
        if ($user->role === 'owner') {
            $rules['farm_name'] = 'required|string';
            $rules['address'] = 'nullable|string';
        }

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        // 3. อัปเดตข้อมูลตาราง Users
        $user->name = $request->name;
        // ถ้ามีการพิมพ์รหัสผ่านใหม่มา ให้เข้ารหัสแล้วอัปเดต
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        // 4. อัปเดตข้อมูลตาราง Owners (ถ้าเป็นเกษตรกร)
        if ($user->role === 'owner' && $user->owner) {
            $user->owner->update([
                'farm_name' => $request->farm_name,
                'address' => $request->address
            ]);
        }

        return response()->json([
            'message' => 'อัปเดตข้อมูลส่วนตัวสำเร็จ',
            'user' => clone $user->load(['owner', 'veterinarian'])
        ]);
    }
}