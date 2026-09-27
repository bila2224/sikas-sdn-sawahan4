<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wali_murid', function (Blueprint $table) {
            $table->string('nik', 20)->nullable()->after('nama_wali');
            $table->string('email', 100)->nullable()->after('pekerjaan');
        });
    }

    public function down(): void
    {
        Schema::table('wali_murid', function (Blueprint $table) {
            $table->dropColumn(['nik', 'email']);
        });
    }
};
