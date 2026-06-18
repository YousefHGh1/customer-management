<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(): View
    {
        $customers = Customer::latest()->get();

        return view('customers.index', compact('customers'));
    }

    public function create(): View
    {
        return view('customers.create');
    }

    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        $customer = Customer::create([
            ...$request->validated(),
            'created_by' => auth()->id(),
        ]);

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', 'تمت إضافة الزبون بنجاح.');
    }

    public function show(Customer $customer): View
    {
        $transactions = $customer->transactions()->with('user')->latest('transaction_date')->latest('id')->paginate(20, ['*'], 'transactions_page');
        $payments = $customer->payments()->with('user')->latest('payment_date')->latest('id')->paginate(20, ['*'], 'payments_page');

        return view('customers.show', compact('customer', 'transactions', 'payments'));
    }

    public function edit(Customer $customer): View
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(UpdateCustomerRequest $request, Customer $customer): RedirectResponse
    {
        $customer->update($request->validated());

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', 'تم تعديل بيانات الزبون بنجاح.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        if (! auth()->user()->isAdmin()) {
            abort(403, 'حذف الزبائن متاح للمدير فقط.');
        }

        $customer->delete();

        return redirect()
            ->route('customers.index')
            ->with('success', 'تم حذف الزبون بنجاح.');
    }

    /**
     * استرجاع زبون محذوف منطقياً (Admin فقط)
     */
    public function restore(int $id): RedirectResponse
    {
        if (! auth()->user()->isAdmin()) {
            abort(403);
        }

        $customer = Customer::onlyTrashed()->findOrFail($id);
        $customer->restore();

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', 'تم استرجاع الزبون بنجاح.');
    }

    /**
     * قائمة الزبائن المحذوفين (Admin فقط)
     */
    public function trashed(): View
    {
        if (! auth()->user()->isAdmin()) {
            abort(403);
        }

        $customers = Customer::onlyTrashed()->latest()->get();

        return view('customers.trashed', compact('customers'));
    }
}