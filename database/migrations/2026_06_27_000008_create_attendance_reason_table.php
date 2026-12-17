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
        Schema::create('attendance_reason', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained('classes')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('student')->onDelete('cascade');
            $table->text('reason_text');
            $table->string('file_path', 255)->nullable();
            $table->enum('status', ['Pending', 'Locked'])->default('Pending');
            $table->timestamp('submitted_at')->useCurrent();
            $table->timestamps();

            $table->unique(['class_id', 'student_id'], 'unique_reason');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_reason');
    }
};
