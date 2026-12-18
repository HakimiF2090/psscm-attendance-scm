<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * CR-003: index untuk query laporan kehadiran.
     */
    public function up(): void
    {
        Schema::table('attendance', function (Blueprint $table) {
            $table->index(['student_id', 'class_id', 'status'], 'attendance_report_index');
        });
    }

    public function down(): void
    {
        Schema::table('attendance', function (Blueprint $table) {
            $table->dropIndex('attendance_report_index');
        });
    }
};
