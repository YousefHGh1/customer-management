<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;

class TransactionController extends Controller
{
    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['amount'] = $data['phone_count'] * $data['phone_price']; // حساب المبلغ تلقائياً
        $data['user_id'] = auth()->id();

        Transaction::create($data);

        return redirect()
            ->route('customers.show', $data['customer_id'])
            ->with('success', 'تمت إضافة حركة التوريد بنجاح.');
    }

    public function update(UpdateTransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        $data = $request->validated();
        $data['amount'] = $data['phone_count'] * $data['phone_price'];

        $transaction->update($data);

        return redirect()
            ->route('customers.show', $transaction->customer_id)
            ->with('success', 'تم تعديل الحركة بنجاح.');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        if (! auth()->user()->isAdmin()) {
            abort(403, 'حذف الحركات متاح للمدير فقط.');
        }

        $customerId = $transaction->customer_id;
        $transaction->delete();

        return redirect()
            ->route('customers.show', $customerId)
            ->with('success', 'تم حذف الحركة بنجاح.');
    }
}
