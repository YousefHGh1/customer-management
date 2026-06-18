<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * تقرير يومي: كل الحركات والدفعات في يوم محدد
     */
    public function daily(Request $request): View
    {
        $date = $request->input('date', today()->toDateString());

        $transactions = Transaction::with('customer', 'user')
            ->whereDate('transaction_date', $date)
            ->orderBy('id')
            ->get();

        $payments = Payment::with('customer', 'user')
            ->whereDate('payment_date', $date)
            ->orderBy('id')
            ->get();

        $totals = [
            'phones' => (int) $transactions->sum('phone_count'),
            'debt' => (float) $transactions->sum('amount'),
            'paid' => (float) $payments->sum('amount'),
        ];

        return view('reports.daily', compact('transactions', 'payments', 'totals', 'date'));
    }

    /**
     * تقرير شهري: إجماليات الحركات والدفعات مجمعة حسب اليوم خلال شهر محدد
     */
    public function monthly(Request $request): View
    {
        $month = (int) $request->input('month', now()->month);
        $year = (int) $request->input('year', now()->year);

        $transactions = Transaction::with('customer')
            ->whereMonth('transaction_date', $month)
            ->whereYear('transaction_date', $year)
            ->get();

        $payments = Payment::whereMonth('payment_date', $month)
            ->whereYear('payment_date', $year)
            ->get();

        $byDay = $transactions->groupBy(fn ($t) => $t->transaction_date->format('Y-m-d'))
            ->map(function ($group, $day) use ($payments) {
                $paidThatDay = $payments->filter(fn ($p) => $p->payment_date->format('Y-m-d') === $day)->sum('amount');

                return [
                    'date' => $day,
                    'phones' => (int) $group->sum('phone_count'),
                    'debt' => (float) $group->sum('amount'),
                    'paid' => (float) $paidThatDay,
                ];
            })
            ->sortBy('date')
            ->values();

        $totals = [
            'phones' => (int) $transactions->sum('phone_count'),
            'debt' => (float) $transactions->sum('amount'),
            'paid' => (float) $payments->sum('amount'),
        ];

        return view('reports.monthly', compact('byDay', 'totals', 'month', 'year'));
    }

    /**
     * تقرير حسب الزبون: ملخص ديون/مدفوعات/رصيد لكل زبون
     */
    public function byCustomer(Request $request): View
    {
        $from = $request->input('from');
        $to = $request->input('to');

        $customers = Customer::query()
            ->withCount(['transactions' => function ($q) use ($from, $to) {
                if ($from) {
                    $q->where('transaction_date', '>=', $from);
                }
                if ($to) {
                    $q->where('transaction_date', '<=', $to);
                }
            }])
            ->orderByDesc('total_debt')
            ->get();

        return view('reports.customers', compact('customers', 'from', 'to'));
    }
}
