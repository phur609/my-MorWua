<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Animal;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AnimalController extends Controller
{
    // 📋 ดูรายการสัตว์ (ค้นหา + แบ่งหน้า)
    public function index(Request $request)
    {
        $user = auth('api')->user();
        if ($user->role !== 'owner' || !$user->owner) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $query = Animal::where('owner_id', $user->owner->id);

        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('code', 'like', "%{$searchTerm}%")
                  ->orWhere('name', 'like', "%{$searchTerm}%");
            });
        }

        $animals = $query->orderBy('created_at', 'desc')->paginate(5);
        return response()->json($animals);
    }

    // 🗑️ ลบข้อมูลสัตว์
    public function destroy($id)
    {
        $user = auth('api')->user();
        $animal = Animal::find($id);

        if (!$animal) {
            return response()->json(['error' => 'ไม่พบข้อมูล'], 404);
        }

        if ($animal->owner_id !== $user->owner->id) {
            return response()->json(['error' => 'ไม่อนุญาตให้ลบข้อมูลสัตว์ของผู้อื่น'], 403);
        }

        // ลบรูปภาพออกจากเซิร์ฟเวอร์
        if ($animal->image) {
            Storage::disk('public')->delete($animal->image);
        }

        $animal->delete();
        return response()->json(['message' => 'ลบข้อมูลสำเร็จ']);
    }

    // ✏️ แก้ไขข้อมูลสัตว์
    public function update(Request $request, $id)
    {
        $user = auth('api')->user();
        $animal = Animal::find($id);

        if (!$animal) return response()->json(['error' => 'ไม่พบข้อมูล'], 404);

        if ($animal->owner_id !== $user->owner->id) {
            return response()->json(['error' => 'ไม่อนุญาตให้แก้ไขข้อมูลสัตว์ของผู้อื่น'], 403);
        }

        $validator = Validator::make($request->all(), [
            'code' => 'required|string|unique:animals,code,' . $id, 
            'name' => 'nullable|string',
            'type' => 'required|in:cow,buffalo',
            'gender' => 'required|in:male,female',
            // 💡 ยังคงอนุญาตไฟล์ .webp และขนาด 5MB ไว้ให้ครับ
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        if ($validator->fails()) return response()->json($validator->errors(), 422);

        // จัดการรูปภาพใหม่ (เซฟลงโฟลเดอร์ในเครื่อง)
        if ($request->hasFile('image')) {
            if ($animal->image) {
                Storage::disk('public')->delete($animal->image);
            }
            $animal->image = $request->file('image')->store('animals', 'public');
        }

        $animal->code = $request->code;
        $animal->name = $request->name;
        $animal->type = $request->type;
        $animal->gender = $request->gender;
        $animal->breed = $request->breed;
        if($request->has('birth_date')){
             $animal->birth_date = $request->birth_date;
        }
        $animal->save();

        return response()->json(['message' => 'แก้ไขข้อมูลสำเร็จ', 'data' => $animal]);
    }

    // ➕ เพิ่มสัตว์ใหม่
    public function store(Request $request)
    {
        $user = auth('api')->user();

        $validator = Validator::make($request->all(), [
            'code' => 'required|string|unique:animals,code',
            'name' => 'nullable|string',
            'type' => 'required|in:cow,buffalo',
            'gender' => 'required|in:male,female',
            // 💡 ยังคงอนุญาตไฟล์ .webp และขนาด 5MB ไว้ให้ครับ
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // จัดการรูปภาพ (เซฟลงโฟลเดอร์ storage/app/public/animals ในเครื่อง)
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('animals', 'public');
        }

        $animal = Animal::create([
            'owner_id' => $user->owner->id,
            'code' => $request->code,
            'name' => $request->name,
            'type' => $request->type,
            'gender' => $request->gender,
            'breed' => $request->breed,
            'birth_date' => $request->birth_date,
            'image' => $imagePath,
            'status' => 'healthy'
        ]);

        return response()->json(['message' => 'เพิ่มข้อมูลสัตว์สำเร็จ', 'data' => $animal], 201);
    }

    // 🔍 ดูรายละเอียดสัตว์ 1 ตัว
    public function show($id)
    {
        $animal = Animal::find($id);
        if (!$animal) return response()->json(['error' => 'ไม่พบข้อมูล'], 404);
        return response()->json($animal);
    }
}