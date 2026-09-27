<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('guru', function (Blueprint $table) {
            $table->enum('status_kepegawaian', ['PNS', 'PPPK', 'PPPK PW', 'GTT', 'PTT'])
                  ->nullable()->after('jabatan');
        });
    }

    public function down(): void
    {
        Schema::table('guru', function (Blueprint $table) {
            $table->dropColumn('status_kepegawaian');
        });
    }
};
