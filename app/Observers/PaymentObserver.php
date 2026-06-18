<?php

namespace App\Observers;

use App\Models\Payment;

class PaymentObserver
{
    public function created(Payment $payment): void
    {
        $payment->customer()->increment('total_paid', $payment->amount);
    }

    public function updated(Payment $payment): void
    {
        if ($payment->wasChanged('amount')) {
            $original = (float) $payment->getOriginal('amount');
            $current = (float) $payment->amount;
            $diff = $current - $original;

            if ($diff !== 0.0) {
                $payment->customer()->increment('total_paid', $diff);
            }
        }

        if ($payment->wasChanged('customer_id')) {
            $oldCustomerId = $payment->getOriginal('customer_id');
            $oldCustomer = \App\Models\Customer::find($oldCustomerId);
            $oldCustomer?->decrement('total_paid', $payment->amount);
            $payment->customer()->increment('total_paid', $payment->amount);
        }
    }

    public function deleted(Payment $payment): void
    {
        $payment->customer()->decrement('total_paid', $payment->amount);
    }

    public function restored(Payment $payment): void
    {
        $payment->customer()->increment('total_paid', $payment->amount);
    }
}
