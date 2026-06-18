<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');                 // الاسم - إجباري
            $table->string('phone')->nullable();     // رقم الجوال - اختياري
            $table->text('notes')->nullable();        // ملاحظات

            // أعمدة محسوبة/مخزّنة لتسريع شاشة لوحة التحكم والتقارير
            // يتم تحديثها تلقائياً عبر Observers عند إضافة/تعديل/حذف الحركات والدفعات
            $table->decimal('total_debt', 14, 2)->default(0);  // إجمالي الدين
            $table->decimal('total_paid', 14, 2)->default(0);  // إجمالي المدفوع

            $table->foreignId('created_by')->nullable()
                ->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes(); // حذف منطقي
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
