<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MenuItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('menu_item')?->id;

        return [
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150',
                Rule::unique('menu_items', 'name')
                    ->where('category_id', $this->category_id)
                    ->ignore($id)],
            'description'  => ['nullable', 'string', 'max:500'],
            'price'        => ['required', 'numeric', 'min:1',
                'max:9999.99'],
            'stock_qty'    => ['required', 'integer', 'min:0', 'max:9999'],
            'is_available' => ['nullable', 'boolean'],
        ];
    }
}
