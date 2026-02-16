<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('owners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // ผูกกับตาราง users
            $table->string('farm_name'); // ชื่อฟาร์ม
            $table->text('address')->nullable(); // ที่อยู่ (ไม่บังคับ)
            $table->string('phone')->nullable(); // เบอร์โทรสำรอง (ไม่บังคับ)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('owners');
    }
};