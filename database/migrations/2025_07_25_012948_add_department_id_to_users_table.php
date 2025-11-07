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
        Schema::table('users', function (Blueprint $table) {
            // Add department_id column with foreign key
            $table->unsignedBigInteger('department_id')->nullable()->after('role');
            $table->foreign('department_id')->references('id')->on('departments')->onDelete('set null');

            // Update role column to use enum
            $table->dropColumn('role');
        });

        // Add role column back with new enum values
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['super_admin', 'admin_prodi'])->default('admin_prodi')->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop foreign key and department_id
            $table->dropForeign(['department_id']);
            $table->dropColumn('department_id');

            // Revert role column
            $table->dropColumn('role');
        });

        // Add back old role column
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->after('name');
        });
    }
};