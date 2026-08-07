<?php

namespace App\Http\Requests;

use App\Models\ExpenseCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return $this->expenseRules();
    }

    /**
     * @return array<string, mixed>
     */
    protected function expenseRules(?int $expenseId = null): array
    {
        return [
            'voucher_number' => [
                'required',
                'string',
                'max:100',
                Rule::unique('expenses', 'voucher_number')->ignore($expenseId),
            ],
            'expense_date' => ['required', 'date'],
            'particular' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::exists('expense_categories', 'key')],
            'bill_date' => ['nullable', 'date'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'is_paid' => ['nullable', 'boolean'],
            'bill_photos' => ['nullable', 'array', 'max:10'],
            'bill_photos.*' => ['image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'remove_bill_photos' => ['nullable', 'array'],
            'remove_bill_photos.*' => ['string'],
        ];
    }
}
