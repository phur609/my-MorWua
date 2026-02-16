<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('treatments', function (Blueprint $table) {
            $table->id();
            
            // ผูกกับเคสไหน? หมอคนไหนทำ?
            $table->foreignId('case_id')->constrained('cases')->onDelete('cascade');
            $table->foreignId('vet_id')->constrained('veterinarians')->onDelete('cascade');
            
            // รายละเอียดการรักษา
            $table->text('diagnosis'); // การวินิจฉัยโรค
            $table->text('treatment_details'); // รายละเอียดการรักษา
            $table->string('medicine')->nullable(); // ยาที่ใช้
            $table->string('price')->nullable(); // ค่ารักษา (ถ้ามี)
            $table->date('next_appointment')->nullable(); // นัดดูอาการครั้งหน้า
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('treatments');
    }
};