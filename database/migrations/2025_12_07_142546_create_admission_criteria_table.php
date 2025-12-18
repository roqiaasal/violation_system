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
        Schema::create('admission_criteria', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('program_id');
            $table->string('criteria_name')->nullable()->comment('اسم المعيار');
            $table->string('required_value')->nullable()->comment('القيمة المطلوبة للمعيار');
            $table->string('dedcription')->nullable()->comment('وصف المعيار');
            $table->boolean('is_mandatory')->default(1)->comment('هل المعيار الزامي');
            $table->date('start_year')->nullable()->comment('سنة وضع المعيار');
            $table->boolean('is_active')->nullable()->comment('هل المعيار ما زال فعال');
            $table->timestamps();

            // Foreign Key
            $table->foreign('program_id')->references('id')->on('programs');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admission_criteria');
    }
};
