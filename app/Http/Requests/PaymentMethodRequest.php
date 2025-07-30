<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentMethodRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'payment_type' => 'required|in:bank,wallet',
        ];

        // Conditional validation based on payment type
        if ($this->payment_type === 'bank') {
            $rules['account_name'] = 'required|string|max:255';
            $rules['bank_name'] = 'required|string|max:255';
            $rules['account_number'] = 'required|string';
        } elseif ($this->payment_type === 'wallet') {
            $rules['wallet_name'] = 'required|string|max:255';
            $rules['wallet_address'] = 'required|string';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'payment_type.required' => 'Please select a payment type.',
            'payment_type.in' => 'Invalid payment type selected.',
            'account_name.required' => 'Account name is required for bank payments.',
            'bank_name.required' => 'Bank name is required for bank payments.',
            'account_number.required' => 'Account number is required for bank payments.',
            'wallet_name.required' => 'Wallet name is required for wallet payments.',
            'wallet_address.required' => 'Wallet address is required for wallet payments.',
        ];
    }
}
