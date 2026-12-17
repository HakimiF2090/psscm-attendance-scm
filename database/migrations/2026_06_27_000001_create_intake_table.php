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
        Schema::create('intake', function (Blueprint $table) {
            $table->id();
            $table->year('year');
            $table->string('sesi', 50);
            $table->timestamps();

            $table->unique(['year', 'sesi'], 'unique_intake_year_sesi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('intake');
    }
};
