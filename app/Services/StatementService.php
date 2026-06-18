<?php

namespace App\Services;

use App\Models\Customer;
use Illuminate\Support\Collection;

class StatementService
{
    /**
     * يبني كشف حساب الزبون: يجمع الحركات والدفعات، يرتبها زمنياً،
     * ويحسب الرصيد بعد كل حركة (Running Balance).
     *
     * @return array{rows: Collection, opening_balance: float, closing_balance: float, total_debt: float, total_paid: float}
     */
    public static function build(Customer $customer, ?string $from = null, ?string $to = null): array
    {
        // الرصيد الافتتاحي = إجمالي ما قبل بداية الفترة المختارة (إن وجد فلتر تاريخ)
        $openingBalance = 0.0;

        if ($from) {
            $debtBefore = $customer->transactions()
                ->where('transaction_date', '<', $from)
                ->sum('amount');

            $paidBefore = $customer->payments()
                ->where('payment_date', '<', $from)
                ->sum('amount');

            $openingBalance = (float) $debtBefore - (float) $paidBefore;
        }

        $transactionsQuery = $customer->transactions()->with('user');
        $paymentsQuery = $customer->payments()->with('user');

        if ($from) {
            $transactionsQuery->where('transaction_date', '>=', $from);
            $paymentsQuery->where('payment_date', '>=', $from);
        }

        if ($to) {
            $transactionsQuery->where('transaction_date', '<=', $to);
            $paymentsQuery->where('payment_date', '<=', $to);
        }

        $transactions = $transactionsQuery->get()->map(function ($t) {
            return [
                'date' => $t->transaction_date,
                'created_at' => $t->created_at,
                'type' => 'transaction',
                'type_label' => 'توريد هواتف',
                'details' => "عدد: {$t->phone_count} × سعر: ".number_format((float) $t->phone_price, 2),
                'debit' => (float) $t->amount,   // يضاف للدين
                'credit' => 0.0,
                'user' => $t->user?->name,
                'notes' => $t->notes,
            ];
        });

        $payments = $paymentsQuery->get()->map(function ($p) {
            return [
                'date' => $p->payment_date,
                'created_at' => $p->created_at,
                'type' => 'payment',
                'type_label' => 'دفعة سداد',
                'details' => $p->notes ?: '-',
                'debit' => 0.0,
                'credit' => (float) $p->amount, // يخصم من الدين
                'user' => $p->user?->name,
                'notes' => $p->notes,
            ];
        });

        $rows = $transactions->concat($payments)
            ->sort(function ($a, $b) {
                // ترتيب حسب التاريخ أولاً
                $dateCmp = $a['date']->format('Y-m-d') <=> $b['date']->format('Y-m-d');
                if ($dateCmp !== 0) {
                    return $dateCmp;
                }
                // إذا كان التاريخ متساوياً، رتب حسب وقت الإنشاء
                return $a['created_at']->format('Y-m-d H:i:s') <=> $b['created_at']->format('Y-m-d H:i:s');
            })
            ->values();

        $runningBalance = $openingBalance;
        $totalDebit = 0.0;
        $totalCredit = 0.0;

        $rows = $rows->map(function ($row) use (&$runningBalance, &$totalDebit, &$totalCredit) {
            $runningBalance += $row['debit'] - $row['credit'];
            $totalDebit += $row['debit'];
            $totalCredit += $row['credit'];
            $row['balance'] = $runningBalance;

            return $row;
        });

        return [
            'rows' => $rows,
            'opening_balance' => $openingBalance,
            'closing_balance' => $runningBalance,
            'total_debt' => $totalDebit,
            'total_paid' => $totalCredit,
        ];
    }
}