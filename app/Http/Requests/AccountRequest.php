<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('accounts')
                    ->where('user_id', $this->user()->id)
                    ->ignore($this->route('account')),
            ],
            'initial_balance' => ['required', 'numeric', 'between:-9999999999.99,9999999999.99'],
        ];
    }
}
