<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PlaceOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isCustomer() ?? false;
    }

    public function rules(): array
    {
        return [
            'delivery_address' => ['required', 'string', 'min:8', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'payment_method' => ['required', 'in:cod'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'delivery_address.min' => 'Please enter a full delivery address (street, number, area).',
            'phone.regex' => 'Enter a valid phone number so the rider can reach you.',
            'payment_method.in' => 'Only Cash on Delivery is available right now.',
        ];
    }
}
