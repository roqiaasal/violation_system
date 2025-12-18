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
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('name_ar')->nullable();
            $table->string('name_en')->nullable();
            $table->unsignedBigInteger('faculty_id');
            $table->date('start_year')->nullable();
            $table->boolean('is_active')->nullable();
            $table->unsignedBigInteger('degree_id');
            $table->decimal('min_high_school_average', 19, 0)->nullable()->comment('الحد الادنى لمعدل الثانوية للقبول');
            $table->integer('available_seats')->nullable()->comment('عدد المقاعد المخصصة لهذا البرنامج');
            $table->timestamps();

            // Foreign Keys
            $table->foreign('faculty_id')->references('id')->on('faculties');
            $table->foreign('degree_id')->references('id')->on('academic_degrees');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};

