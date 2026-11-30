<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id'    => ['required', 'exists:customers,id'],
            'payment_method' => ['required', Rule::in(Order::METHODS)],
            'remarks'        => ['nullable', 'string', 'max:255'],
            'items'          => ['required', 'array', 'min:1'],
            'items.*.menu_item_id' => ['required', 'distinct',
                'exists:menu_items,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1',
                'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Add at least one item to the order.',
            'items.*.menu_item_id.required' => 'Select a menu item.',
            'items.*.menu_item_id.distinct' => 'An item is repeated.',
        ];
    }
}
