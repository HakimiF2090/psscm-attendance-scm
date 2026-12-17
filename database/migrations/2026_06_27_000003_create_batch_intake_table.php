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
        Schema::create('batch_intake', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('batch')->onDelete('cascade');
            $table->foreignId('intake_id')->constrained('intake')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['batch_id', 'intake_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batch_intake');
    }
};
