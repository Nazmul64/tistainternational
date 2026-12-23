<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'amount' => ['required', 'numeric', 'gt:0'],
            'payment_method' => ['required', 'string', 'in:bKash,Nagad,Rocket,Bank Transfer,Cash,Other'],
            'sender_number' => ['nullable', 'string', 'max:30'],
            'transaction_id' => ['required', 'string', 'max:120'],
            'payment_proof' => ['nullable', 'string', 'max:255'],
        ];
    }
}
