<?php

namespace App\Http\Requests;

use App\Models\Customer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('customer')?->id;

        return [
            'name' => ['required', 'string', 'max:100',
                "regex:/^[A-Za-z .']+$/"],
            'customer_type' => ['required', Rule::in(Customer::TYPES)],
            'identifier' => ['nullable', 'string', 'max:30',
                Rule::unique('customers', 'identifier')->ignore($id)],
            'phone' => ['required', 'digits:10'],
            'email' => ['nullable', 'email', 'max:255',
                Rule::unique('customers', 'email')->ignore($id)],
        ];
    }

    public function messages(): array
    {
        return [
            'name.regex' => 'The name may contain only letters, spaces, '
                . 'dots and apostrophes.',
        ];
    }
}
