<?php 

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Owner;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // 🟢 LOGIN
    public function login()
    {
        $credentials = request(['email', 'password']); 
        
        /** @var \PHPOpenSourceSaver\JWTAuth\JWT $auth */
        $auth = auth('api');

        if (! $token = $auth->attempt($credentials)) {
            return response()->json(['error' => 'อีเมลหรือรหัสผ่านไม่ถูกต้อง'], 401);
        }
        
        return $this->respondWithToken($token);
    }

    // 🔵 REGISTER (สำหรับ Owner/เกษตรกร)
    public function register(Request $request)
    {
        // 1. ตรวจสอบข้อมูล (เพิ่ม validation address และกำหนดความยาวตัวอักษร)
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'farm_name' => 'required|string|max:255', // ✅ บังคับชื่อฟาร์ม ห้ามยาวเกิน
            'address' => 'nullable|string', // ✅ เพิ่มการตรวจสอบที่อยู่ (อนุญาตให้ว่างได้)
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // 2. สร้าง User (ตาราง users)
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'owner', // ✅ บังคับเป็น owner เสมอสำหรับการสมัครผ่านหน้านี้
        ]);

        // 3. สร้าง Owner (ตาราง owners)
        Owner::create([
            'user_id' => $user->id,
            'farm_name' => $request->farm_name,
            'address' => $request->address,
        ]);

        // 4. ล็อกอินให้อัตโนมัติหลังสมัครเสร็จ
        /** @var \PHPOpenSourceSaver\JWTAuth\JWT $auth */
        $auth = auth('api');
        $token = $auth->login($user); 

        return response()->json([
            'message' => 'สมัครสมาชิกสำเร็จ',
            'user' => $user,
            'token_info' => $this->respondWithToken($token)->original
        ], 201);
    }

    // 👤 ME
    public function me()
    {
        /** @var \App\Models\User|null $user */
        $user = auth('api')->user(); 
        
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        if ($user->role === 'owner') {
            $user->load('owner');
        } elseif ($user->role === 'vet') {
            $user->load('veterinarian');
        }

        return response()->json($user);
    }

    // 🚪 LOGOUT
    public function logout()
    {
        /** @var \PHPOpenSourceSaver\JWTAuth\JWT $auth */
        $auth = auth('api');
        $auth->logout(); 

        return response()->json(['message' => 'ออกจากระบบสำเร็จ']);
    }

    // 🔄 REFRESH TOKEN
    public function refresh()
    {
        /** @var \PHPOpenSourceSaver\JWTAuth\JWT $auth */
        $auth = auth('api');
        return $this->respondWithToken($auth->refresh()); 
    }

    // 🛠 Helper Function
    protected function respondWithToken($token)
    {
        /** @var \PHPOpenSourceSaver\JWTAuth\JWT $auth */
        $auth = auth('api');

        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => $auth->factory()->getTTL() * 60, 
            'user' => $auth->user()
        ]);
    }
}