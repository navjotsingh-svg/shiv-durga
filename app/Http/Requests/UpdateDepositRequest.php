<?php

namespace App\Http\Requests;

class UpdateDepositRequest extends StoreDepositRequest
{
    public function rules(): array
    {
        return $this->depositRules($this->deposit->id);
    }
}
