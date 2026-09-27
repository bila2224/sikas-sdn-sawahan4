<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat', function (Blueprint $table) {
            $table->string('kategori', 100)->nullable()->after('jenis_surat');
            $table->enum('sumber', ['generate', 'upload'])->default('generate')->after('kategori');
            $table->string('file_upload')->nullable()->after('file_cetak');
        });
    }

    public function down(): void
    {
        Schema::table('surat', function (Blueprint $table) {
            $table->dropColumn(['kategori', 'sumber', 'file_upload']);
        });
    }
};
