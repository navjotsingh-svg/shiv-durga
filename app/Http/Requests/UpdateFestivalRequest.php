<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateFestivalRequest extends StoreFestivalRequest
{
    public function rules(): array
    {
        return [
            'label' => [
                'required',
                'string',
                'max:255',
                Rule::unique('festivals', 'label')->ignore($this->festival->id),
            ],
        ];
    }
}
