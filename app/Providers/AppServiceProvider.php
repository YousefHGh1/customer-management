<?php

namespace App\Providers;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Transaction;
use App\Observers\AuditObserver;
use App\Observers\PaymentObserver;
use App\Observers\TransactionObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // تحديث أرصدة الزبون تلقائياً + تسجيل العمليات في سجل التدقيق (Audit Log)
        Customer::observe(AuditObserver::class);
        Transaction::observe([TransactionObserver::class, AuditObserver::class]);
        Payment::observe([PaymentObserver::class, AuditObserver::class]);
    }
}
