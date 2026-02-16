<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('animals', function (Blueprint $table) {
            $table->id();
            // ผูกกับตาราง owners (เจ้าของฟาร์ม)
            $table->foreignId('owner_id')->constrained('owners')->onDelete('cascade');
            
            $table->string('code')->unique(); // เบอร์หู (ห้ามซ้ำ)
            $table->string('name')->nullable(); // ชื่อสัตว์
            $table->enum('type', ['cow', 'buffalo']); // ชนิด: วัว หรือ ควาย
            $table->enum('gender', ['male', 'female']); // เพศ
            $table->string('breed')->nullable(); // สายพันธุ์
            $table->date('birth_date')->nullable(); // วันเกิด (เอาไว้คำนวณอายุ)
            $table->string('image')->nullable(); // เก็บ path รูปภาพ
            $table->enum('status', ['healthy', 'sick', 'dead', 'sold'])->default('healthy'); // สถานะปัจจุบัน
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('animals');
    }
};