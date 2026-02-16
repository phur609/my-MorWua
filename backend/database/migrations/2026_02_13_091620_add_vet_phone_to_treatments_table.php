<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('treatments', function (Blueprint $table) {
            $table->string('vet_phone')->nullable()->after('vet_id'); // ✅ เพิ่มเบอร์โทรหมอ
        });
    }
    public function down(): void {
        Schema::table('treatments', function (Blueprint $table) {
            $table->dropColumn('vet_phone');
        });
    }
};