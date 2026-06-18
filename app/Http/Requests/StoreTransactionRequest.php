<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'exists:customers,id'],
            'phone_count' => ['required', 'integer', 'min:1'],
            'phone_price' => ['required', 'numeric', 'min:0'],
            'transaction_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_id.required' => 'يجب اختيار الزبون.',
            'phone_count.required' => 'عدد الهواتف إجباري.',
            'phone_count.min' => 'عدد الهواتف يجب أن يكون 1 على الأقل.',
            'phone_price.required' => 'سعر الهاتف إجباري.',
            'phone_price.min' => 'سعر الهاتف لا يمكن أن يكون سالباً.',
            'transaction_date.required' => 'تاريخ الحركة إجباري.',
        ];
    }
}
