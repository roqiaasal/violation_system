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
        Schema::create('exception_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_no')->nullable()->comment('رقم الطلب العام');
            $table->unsignedBigInteger('violation_id')->nullable(); // سيتم إضافة المفتاح الخارجي لاحقاً
            $table->unsignedBigInteger('created_by')->comment('من قدم الطلب مثلا موظف القبول');
            $table->string('reason')->nullable();
            $table->string('request_attachment')->nullable()->comment('مرفق الاستثناء يعني ملفات مبرردة');
            $table->integer('request_date')->nullable()->comment('تاريخ طلب الاستثاء');
            $table->string('status')->nullable()->comment('حالة طلب الاستثناء: قيد المراجعة، معتمد جزئيا، مرفوض، معتمد بشكل كلي');
            $table->date('approved_at')->nullable()->comment('تاريخ الموافقة على الاستثناء');
            $table->timestamps();
            $table->string('current_satge')->nullable()->comment('المرحلة الحالية للموافقة: كلية، جامعة، وزارة');

            // Foreign Key
            $table->foreign('created_by')->references('id')->on('users');
            // $table->foreign('violation_id')->references('id')->on('violations'); // سيتم إضافته في هجرة جدول violations
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exception_requests');
    }
};
