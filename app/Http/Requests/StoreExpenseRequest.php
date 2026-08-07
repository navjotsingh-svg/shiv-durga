<?php

namespace App\Http\Requests;

use App\Models\ExpenseCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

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

    protected function prepareForValidation(): void
    {
        if ($this->festival === '') {
            $this->merge(['festival' => null]);
        }

        if ($this->input('entry_mode') === 'items') {
            $items = collect($this->input('expense_items', []))
                ->map(function ($item) {
                    if (! is_array($item)) {
                        return null;
                    }

                    $particular = trim((string) ($item['particular'] ?? ''));
                    $amount = round((float) ($item['amount'] ?? 0), 2);

                    if ($particular === '' || $amount <= 0) {
                        return null;
                    }

                    return [
                        'particular' => $particular,
                        'amount' => $amount,
                    ];
                })
                ->filter()
                ->values()
                ->all();

            $this->merge([
                'expense_items' => $items,
                'amount' => collect($items)->sum('amount'),
                'particular' => collect($items)->pluck('particular')->implode(', '),
            ]);
        } else {
            $this->merge([
                'expense_items' => null,
            ]);
        }
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($this->input('entry_mode') !== 'items') {
                return;
            }

            $items = $this->input('expense_items', []);

            if ($items === []) {
                $validator->errors()->add('expense_items', 'Add at least one item with name and amount.');
            }
        });
    }

    /**
     * @return array<string, mixed>
     */
    protected function expenseRules(?int $expenseId = null): array
    {
        return [
            'entry_mode' => ['required', Rule::in(['simple', 'items'])],
            'voucher_number' => [
                'required',
                'string',
                'max:100',
                Rule::unique('expenses', 'voucher_number')->ignore($expenseId),
            ],
            'expense_date' => ['required', 'date'],
            'particular' => [Rule::requiredIf(fn () => $this->input('entry_mode') === 'simple'), 'nullable', 'string', 'max:255'],
            'category' => ['required', Rule::exists('expense_categories', 'key')],
            'festival' => ['nullable', Rule::exists('festivals', 'key')],
            'bill_date' => ['nullable', 'date'],
            'amount' => [Rule::requiredIf(fn () => $this->input('entry_mode') === 'simple'), 'nullable', 'numeric', 'min:0.01'],
            'expense_items' => [Rule::requiredIf(fn () => $this->input('entry_mode') === 'items'), 'nullable', 'array', 'min:1'],
            'expense_items.*.particular' => ['required_with:expense_items', 'string', 'max:255'],
            'expense_items.*.amount' => ['required_with:expense_items', 'numeric', 'min:0.01'],
            'payment_method' => [
                Rule::requiredIf(fn () => $this->boolean('is_paid')),
                'nullable',
                'string',
                'max:100',
            ],
            'remarks' => ['nullable', 'string', 'max:1000'],
            'is_paid' => ['nullable', 'boolean'],
            'bill_photos' => ['nullable', 'array', 'max:10'],
            'bill_photos.*' => ['image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'remove_bill_photos' => ['nullable', 'array'],
            'remove_bill_photos.*' => ['string'],
        ];
    }
}
