<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateExpenseCategoryRequest extends StoreExpenseCategoryRequest
{
    public function rules(): array
    {
        return [
            'label' => [
                'required',
                'string',
                'max:255',
                Rule::unique('expense_categories', 'label')->ignore($this->expense_category->id),
            ],
        ];
    }
}
