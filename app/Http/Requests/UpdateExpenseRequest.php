<?php

namespace App\Http\Requests;

class UpdateExpenseRequest extends StoreExpenseRequest
{
    public function rules(): array
    {
        return $this->expenseRules($this->expense->id);
    }
}
