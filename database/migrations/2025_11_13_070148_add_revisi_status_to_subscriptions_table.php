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
        Schema::table('subscriptions', function (Blueprint $table) {
            // 1. Tambah kolom untuk alasan revisi
            // Kita taruh setelah 'status' agar rapi
            $table->text('revision_note')->nullable()->after('status');

            // 2. Ubah kolom 'status' ENUM untuk menambah 'revisi'
            // Formatnya: 'kolom', 'array_nilai_baru' ->change()
            $table->enum('status', ['pending', 'active', 'expired', 'failed', 'revisi'])
                  ->default('pending')
                  ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            // 1. Hapus kolom 'revision_note'
            $table->dropColumn('revision_note');

            // 2. Kembalikan 'status' ke nilai lama (tanpa 'revisi')
            $table->enum('status', ['pending', 'active', 'expired', 'failed'])
                  ->default('pending')
                  ->change();
        });
    }
};