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
        Schema::table('rekap_data', function (Blueprint $table) {
            $table->string('nama_mahasiswa')->after('nrp');
            $table->foreignId('department_id')->constrained('departments')->after('nama_mahasiswa');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rekap_data', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropColumn(['nama_mahasiswa', 'department_id']);
        });
    }
};
