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
        Schema::create('veterinarians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // ผูกกับตาราง users
            $table->string('license_number')->unique(); // เลขใบประกอบวิชาชีพ (ห้ามซ้ำ)
            $table->string('specialization')->nullable(); // ความเชี่ยวชาญ (เช่น อายุรกรรม, ศัลยกรรม)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('veterinarians');
    }
};