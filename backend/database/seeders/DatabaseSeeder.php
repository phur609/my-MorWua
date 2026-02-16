<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Owner;
use App\Models\Veterinarian;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 👑 1. สร้างบัญชี Admin
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('123456'),
            'role' => 'admin',
        ]);

        // 🚜 2. สร้างบัญชี เกษตรกร (Owner)
        $owner = User::create([
            'name' => 'สมหมาย ฟาร์มเจริญ',
            'email' => 'owner@owner.com',
            'password' => Hash::make('123456'),
            'role' => 'owner',
        ]);
        Owner::create([
            'user_id' => $owner->id,
            'farm_name' => 'ฟาร์มเจริญสุข',
            'address' => '123 หมู่ 4 จ.เชียงใหม่',
        ]);

        // 🩺 3. สร้างบัญชี สัตวแพทย์ (Vet)
        $vet = User::create([
            'name' => 'น.สพ. สมชาย ใจดี',
            'email' => 'vet@vet.com',
            'password' => Hash::make('123456'),
            'role' => 'vet',
        ]);
        Veterinarian::create([
            'user_id' => $vet->id,
            'license_number' => 'VET-9999',
        ]);
    }
}