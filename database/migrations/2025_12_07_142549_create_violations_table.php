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
        Schema::create('violations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('exception_request_id');
            $table->unsignedBigInteger('program_id');
            $table->unsignedBigInteger('criteria_id');
            $table->unsignedBigInteger('violation_type_id');
            $table->string('actual_value')->nullable()->comment('القيمة الفعلية التي لم تحقق الشرط');
            $table->string('status')->nullable()->comment('حالة الطالب ضمن طلب الاستثناء: قيد المراجعة، مرفوض، مقبول = مستثنى');
            $table->date('violation_date')->nullable()->comment('تاريخ تسجيل المخالفة');
            $table->timestamps();

            // Foreign Keys
            $table->foreign('student_id')->references('id')->on('students');
            $table->foreign('exception_request_id')->references('id')->on('exception_requests');
            $table->foreign('program_id')->references('id')->on('programs');
            $table->foreign('criteria_id')->references('id')->on('admission_criteria');
            $table->foreign('violation_type_id')->references('id')->on('violation_types');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('violations');
    }
};
