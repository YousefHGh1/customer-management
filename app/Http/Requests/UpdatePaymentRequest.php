<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'amount.required' => 'قيمة الدفعة إجبارية.',
            'amount.min' => 'قيمة الدفعة يجب أن تكون أكبر من صفر.',
            'payment_date.required' => 'تاريخ الدفعة إجباري.',
        ];
    }
}
