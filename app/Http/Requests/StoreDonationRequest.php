<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDonationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return $this->donationRules();
    }

    /**
     * @return array<string, mixed>
     */
    protected function donationRules(?int $donationId = null): array
    {
        return [
            'donor_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'flat_no' => ['nullable', 'string', 'max:50'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'donation_date' => ['required', 'date'],
            'payment_method' => ['required', 'string', 'max:100'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'book_receipt_number' => [
                'required',
                'string',
                'max:100',
                Rule::unique('donations', 'book_receipt_number')->ignore($donationId),
            ],
            'donation_amount_with' => ['nullable', 'string', 'max:255'],
            'amount_given_to_treasurer' => ['nullable', Rule::in(['Yes', 'No'])],
            'collection_by' => ['nullable', 'string', 'max:255'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
