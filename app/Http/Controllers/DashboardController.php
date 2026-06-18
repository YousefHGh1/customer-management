<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalCustomers = Customer::count();
        $totalDebts = (float) Customer::sum('total_debt');
        $totalPayments = (float) Customer::sum('total_paid');
        $totalBalance = $totalDebts - $totalPayments;

        $phonesToday = (int) Transaction::whereDate('transaction_date', today())->sum('phone_count');
        $phonesThisMonth = (int) Transaction::whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->sum('phone_count');

        $lastTransactions = Transaction::with('customer', 'user')->latest()->take(10)->get();
        $lastPayments = Payment::with('customer', 'user')->latest()->take(10)->get();

        // دمج آخر الحركات والدفعات في قائمة واحدة مرتبة بحسب وقت الإضافة
        $lastActivity = $lastTransactions->map(function ($t) {
            return [
                'date' => $t->created_at,
                'type' => 'توريد',
                'customer' => $t->customer?->name ?? 'زبون محذوف',
                'customer_id' => $t->customer?->id ?? 0,
                'amount' => (float) $t->amount,
                'user' => $t->user?->name,
                'badge' => 'danger',
            ];
        })->concat($lastPayments->map(function ($p) {
            return [
                'date' => $p->created_at,
                'type' => 'دفعة',
                'customer' => $p->customer?->name ?? 'زبون محذوف',
                'customer_id' => $p->customer?->id ?? 0,
                'amount' => (float) $p->amount,
                'user' => $p->user?->name,
                'badge' => 'success',
            ];
        }))->sortByDesc('date')->take(10)->values();

        return view('dashboard.index', [
            'totalCustomers' => $totalCustomers,
            'totalDebts' => $totalDebts,
            'totalPayments' => $totalPayments,
            'totalBalance' => $totalBalance,
            'phonesToday' => $phonesToday,
            'phonesThisMonth' => $phonesThisMonth,
            'lastActivity' => $lastActivity,
        ]);
    }
}