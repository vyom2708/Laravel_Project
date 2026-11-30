<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrderUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status'         => ['required', Rule::in(Order::STATUSES)],
            'payment_method' => ['required', Rule::in(Order::METHODS)],
            'payment_status' => ['required',
                Rule::in(Order::PAYMENT_STATUSES)],
            'remarks'        => ['nullable', 'string', 'max:255'],
        ];
    }
}
