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
        Schema::table('violations', function (Blueprint $table) {
            // إضافة عمود minute_id إذا لم يكن موجوداً
            if (!Schema::hasColumn('violations', 'minute_id')) {
                $table->unsignedBigInteger('minute_id')->nullable()->after('student_id');
                $table->foreign('minute_id')->references('id')->on('minutes')->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('violations', function (Blueprint $table) {
            if (Schema::hasColumn('violations', 'minute_id')) {
                $table->dropForeign(['minute_id']);
                $table->dropColumn('minute_id');
            }
        });
    }
};
