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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->integer('seating_no');
            $table->date('graduation_year')->nullable();
            $table->integer('total_scores')->nullable();
            $table->string('student_type')->comment('من نوع A معناه معاه بيانات في نظام الترتبية اي بيانات موثوقة. نوع B اي الطالب ما فيش معاه بيانات راجعة من نظام التربية');
            $table->string('gender')->nullable();
            $table->string('national_id')->nullable();
            $table->date('birth_date')->nullable();
            $table->decimal('high_school_average', 19, 0)->nullable()->comment('معدل الثانوية');
            $table->date('admission_date')->nullable()->comment('تاريخ القبول');
            $table->string('status')->nullable()->comment('عادي، مخالف، مستثنى');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
