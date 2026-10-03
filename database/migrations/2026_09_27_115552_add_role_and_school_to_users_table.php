<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Role system: koopik_super_admin, koopik_staff, school_admin, school_staff
            $table->string('role')->default('school_staff')->after('email');
            // School association (nullable — koopik team members have no school)
            // FK to schools table (created in the next migration, so we defer constraint)
            $table->unsignedBigInteger('school_id')->nullable()->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'school_id']);
        });
    }
};
