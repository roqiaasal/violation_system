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
        Schema::create('program_names_history', function (Blueprint $table) {
            $table->id();
            $table->string('new_name')->nullable();
            $table->date('start_year')->nullable();
            $table->boolean('is_active')->nullable();
            $table->unsignedBigInteger('program_id');
            $table->timestamps(); // غير موجودة في الـ SQL لكن يفضل إضافتها

            // Foreign Key
            $table->foreign('program_id')->references('id')->on('programs');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_names_history');
    }
};
