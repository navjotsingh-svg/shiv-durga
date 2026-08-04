<?php

namespace App\Http\Requests;

class UpdateDonationRequest extends StoreDonationRequest
{
    public function rules(): array
    {
        return $this->donationRules($this->donation->id);
    }
}
