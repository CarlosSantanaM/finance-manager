<?php

namespace App\Http\Requests;

use App\Enums\TransactionType;
use App\Models\Category;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $ownedBy = fn (string $table) => Rule::exists($table, 'id')
            ->where('user_id', $this->user()->id);

        return [
            'account_id' => ['required', 'integer', $ownedBy('accounts')],
            'category_id' => ['required', 'integer', $ownedBy('categories')],
            'type' => ['required', Rule::enum(TransactionType::class)],
            'description' => ['nullable', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'date' => ['required', 'date'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->hasAny(['category_id', 'type'])) {
                    return;
                }

                $category = Category::find($this->input('category_id'));

                if ($category->type->value !== $this->input('type')) {
                    $validator->errors()->add('category_id', __('The category does not match the transaction type.'));
                }
            },
        ];
    }
}
