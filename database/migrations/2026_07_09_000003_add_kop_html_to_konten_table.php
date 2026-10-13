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
        if (Schema::hasTable('konten') && ! Schema::hasColumn('konten', 'kop_html')) {
            Schema::table('konten', function (Blueprint $table) {
                $table->text('kop_html')->nullable()->after('ukuran_kertas');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('konten') && Schema::hasColumn('konten', 'kop_html')) {
            Schema::table('konten', function (Blueprint $table) {
                $table->dropColumn('kop_html');
            });
        }
    }
};
