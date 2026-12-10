<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // enforced by OrderPolicy@updateStatus in the controller
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([Order::PREPARING, Order::OUT_FOR_DELIVERY, Order::DELIVERED, Order::CANCELLED])],
        ];
    }
}
