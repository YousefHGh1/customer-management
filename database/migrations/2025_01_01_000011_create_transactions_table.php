<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // من أضاف الحركة

            $table->unsignedInteger('phone_count');      // عدد الهواتف
            $table->decimal('phone_price', 14, 2);        // سعر الهاتف
            $table->decimal('amount', 14, 2);              // المبلغ = العدد × السعر (محسوب)

            $table->date('transaction_date');             // تاريخ الحركة
            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['customer_id', 'transaction_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
