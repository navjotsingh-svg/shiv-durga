<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDepositRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return $this->depositRules();
    }

    /**
     * @return array<string, mixed>
     */
    protected function depositRules(?int $depositId = null): array
    {
        return [
            'deposit_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'slip_photo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'remove_slip_photo' => ['nullable', 'boolean'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
