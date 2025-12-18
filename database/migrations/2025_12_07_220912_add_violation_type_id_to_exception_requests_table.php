<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // ➊ إضافة العمود فقط دون قيود
        Schema::table('exception_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('exception_requests', 'violation_type_id')) {
                $table->unsignedBigInteger('violation_type_id')->nullable()->after('request_no');
            }
        });

        // ➋ تعبئة بيانات الصفوف القديمة بقيمة افتراضية موجودة داخل violation_types
        DB::table('exception_requests')->update([
            'violation_type_id' => 1 // تأكد أن id=1 موجود فعلاً
        ]);

        // ➌ الآن إضافة المفتاح الخارجي
        Schema::table('exception_requests', function (Blueprint $table) {
            $table->foreign('violation_type_id')
                ->references('id')
                ->on('violation_types')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('exception_requests', function (Blueprint $table) {
            $table->dropForeign(['violation_type_id']);
            $table->dropColumn('violation_type_id');
        });
    }
};
