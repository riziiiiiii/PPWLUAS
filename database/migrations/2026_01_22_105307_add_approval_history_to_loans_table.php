<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            // Tambahkan kolom untuk menyimpan riwayat approval sebagai JSON
            $table->json('approval_history')->nullable()->after('review');
            
            // Kolom untuk menyimpan admin yang approve
            $table->foreignId('approved_by')->nullable()->after('approved_at')->constrained('users')->onDelete('set null');
            
            // Kolom untuk alasan approval/rejection
            $table->text('approval_notes')->nullable()->after('admin_notes');
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn(['approval_history', 'approved_by', 'approval_notes']);
        });
    }
};