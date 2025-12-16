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
        // Menambah kolom boolean (true/false) dengan default false
        $table->boolean('is_mentoring')->default(false)->after('package_id');
    });
    }

    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn('is_mentoring');
        });
    }
};
