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
        if (Schema::hasTable('konten') && ! Schema::hasColumn('konten', 'ukuran_kertas')) {
            Schema::table('konten', function (Blueprint $table) {
                $table->string('ukuran_kertas', 20)->default('A4')->after('kategori');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('konten') && Schema::hasColumn('konten', 'ukuran_kertas')) {
            Schema::table('konten', function (Blueprint $table) {
                $table->dropColumn('ukuran_kertas');
            });
        }
    }
};
