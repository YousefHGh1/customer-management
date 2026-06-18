<?php

namespace App\Observers;

use App\Models\Transaction;

class TransactionObserver
{
    /**
     * عند إضافة حركة جديدة: إضافة المبلغ إلى إجمالي دين الزبون
     */
    public function created(Transaction $transaction): void
    {
        $transaction->customer()->increment('total_debt', $transaction->amount);
    }

    /**
     * عند تعديل الحركة: تعديل الفرق فقط على إجمالي الدين
     */
    public function updated(Transaction $transaction): void
    {
        if ($transaction->wasChanged('amount')) {
            $original = (float) $transaction->getOriginal('amount');
            $current = (float) $transaction->amount;
            $diff = $current - $original;

            if ($diff !== 0.0) {
                $transaction->customer()->increment('total_debt', $diff);
            }
        }

        // إذا تم نقل الحركة لزبون آخر (حالة نادرة) نعالج النقل بأمان
        if ($transaction->wasChanged('customer_id')) {
            $oldCustomerId = $transaction->getOriginal('customer_id');
            $oldCustomer = \App\Models\Customer::find($oldCustomerId);
            $oldCustomer?->decrement('total_debt', $transaction->amount);
            $transaction->customer()->increment('total_debt', $transaction->amount);
        }
    }

    /**
     * عند حذف الحركة (حذف منطقي): خصم المبلغ من إجمالي الدين
     */
    public function deleted(Transaction $transaction): void
    {
        $transaction->customer()->decrement('total_debt', $transaction->amount);
    }

    /**
     * عند استرجاع حركة محذوفة: إعادة إضافة المبلغ
     */
    public function restored(Transaction $transaction): void
    {
        $transaction->customer()->increment('total_debt', $transaction->amount);
    }
}
