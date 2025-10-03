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
        Schema::table('articles', function (Blueprint $table) {
            // Menambahkan kolom admin_id setelah kolom 'id'
            // nullable() berarti kolom ini boleh kosong (untuk artikel lama)
            $table->foreignId('admin_id')->after('id')->nullable()->constrained('admins')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            // Menghapus foreign key dan kolomnya jika migrasi di-rollback
            $table->dropForeign(['admin_id']);
            $table->dropColumn('admin_id');
        });
    }
};
