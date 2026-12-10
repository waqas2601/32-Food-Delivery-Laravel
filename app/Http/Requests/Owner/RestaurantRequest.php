<?php

namespace App\Http\Requests\Owner;

use App\Models\Restaurant;
use Illuminate\Foundation\Http\FormRequest;

class RestaurantRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        if (! $user?->isOwner()) {
            return false;
        }

        // On update the restaurant must belong to this owner (checked before validation runs).
        $restaurant = $this->route('restaurant');

        return ! $restaurant instanceof Restaurant || $user->can('manage', $restaurant);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'cuisine' => ['required', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:1000'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'delivery_fee' => ['required', 'numeric', 'min:0', 'max:100'],
            'min_order' => ['required', 'numeric', 'min:0', 'max:500'],
            'delivery_time' => ['required', 'integer', 'min:5', 'max:180'],
            'opens_at' => ['required', 'date_format:H:i'],
            'closes_at' => ['required', 'date_format:H:i'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
