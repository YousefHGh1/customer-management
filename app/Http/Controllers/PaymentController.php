<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaymentRequest;
use App\Http\Requests\UpdatePaymentRequest;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;

class PaymentController extends Controller
{
    public function store(StorePaymentRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        Payment::create($data);

        return redirect()
            ->route('customers.show', $data['customer_id'])
            ->with('success', 'تم تسجيل دفعة السداد بنجاح.');
    }

    public function update(UpdatePaymentRequest $request, Payment $payment): RedirectResponse
    {
        $payment->update($request->validated());

        return redirect()
            ->route('customers.show', $payment->customer_id)
            ->with('success', 'تم تعديل الدفعة بنجاح.');
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        if (! auth()->user()->isAdmin()) {
            abort(403, 'حذف الدفعات متاح للمدير فقط.');
        }

        $customerId = $payment->customer_id;
        $payment->delete();

        return redirect()
            ->route('customers.show', $customerId)
            ->with('success', 'تم حذف الدفعة بنجاح.');
    }
}
