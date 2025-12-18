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
        Schema::create('exception_approvals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exception_request_id');
            $table->unsignedBigInteger('authority_id');
            $table->unsignedBigInteger('approved_by')->comment('المستخدم الذي اعتمد او رفق');
            $table->string('decision')->nullable()->comment('القرار: معتمد، مرفوض');
            $table->date('approval_date')->nullable()->comment('تاريخ الموافقة او الرفض يعني تاريخ القرار');
            $table->string('notes')->nullable();
            $table->integer('attachment_type')->nullable()->comment('نوع المرفق: مذكرة، محضر، توجية، اي نوع اخر');
            $table->integer('attachment_path')->nullable()->comment('مسار مرفق ان وجد');
            $table->timestamps();

            // Foreign Keys
            $table->foreign('exception_request_id')->references('id')->on('exception_requests');
            $table->foreign('authority_id')->references('id')->on('approval_authorities');
            $table->foreign('approved_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exception_approvals');
    }
};
