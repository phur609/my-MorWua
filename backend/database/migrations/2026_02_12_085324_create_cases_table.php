<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cases', function (Blueprint $table) {
            $table->id();
            
            // ใครแจ้ง? สัตว์ตัวไหน?
            $table->foreignId('owner_id')->constrained('owners')->onDelete('cascade');
            $table->foreignId('animal_id')->constrained('animals')->onDelete('cascade');
            
            // หมอคนไหนรับเคส? (nullable ไว้ก่อน เพราะตอนแจ้งยังไม่มีหมอรับ)
            $table->foreignId('vet_id')->nullable()->constrained('veterinarians')->onDelete('set null');

            // รายละเอียดอาการ
            $table->text('symptoms'); // อาการป่วย
            $table->string('image')->nullable(); // รูปถ่ายอาการป่วย
            
            // 📍 พิกัด GPS (สำคัญมาก!)
            $table->decimal('latitude', 10, 8)->nullable(); // ละติจูด
            $table->decimal('longitude', 11, 8)->nullable(); // ลองจิจูด

            // สถานะเคส
            $table->enum('status', ['pending', 'in_progress', 'completed', 'cancelled'])->default('pending');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cases');
    }
};