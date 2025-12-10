<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom untuk status aktif dan pengurutan manual.
     */
    public function up(): void
    {
        Schema::table('principles', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('description');
            $table->unsignedInteger('sort_order')->default(0)->after('is_active')->index();
        });
    }

    /**
     * Rollback perubahan kolom tambahan.
     */
    public function down(): void
    {
        Schema::table('principles', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'sort_order']);
        });
    }
};

