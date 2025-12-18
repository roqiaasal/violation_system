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
        Schema::create('approval_authorities', function (Blueprint $table) {
            $table->id();
            $table->string('name_ar')->nullable()->comment('الكلية، الجامعة، الوزارة');
            $table->string('name_en')->nullable();
            $table->integer('level_order')->nullable()->comment('ترتيب مرور طلب الاستثاء');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approval_authorities');
    }
};
