<?php

namespace App\Exports;

use App\Models\Expense;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ExpensesExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private readonly ?Collection $expenses = null) {}

    public function collection(): Collection
    {
        return $this->expenses ?? Expense::query()
            ->orderBy('expense_date')
            ->orderBy('id')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Voucher Number',
            'Date',
            'Particular',
            'Category',
            'Event',
            'Bill Date',
            'Amount',
            'Payment Mode',
            'Remarks',
            'Item Details',
        ];
    }

    /**
     * @param  Expense  $expense
     */
    public function map($expense): array
    {
        return [
            $expense->voucher_number,
            $expense->expense_date->format('d-m-Y'),
            $expense->particular,
            $expense->category_label,
            $expense->festival_label,
            $expense->bill_date?->format('d-m-Y'),
            $expense->amount,
            $expense->payment_method,
            $expense->remarks,
            $expense->hasItemizedDetails()
                ? collect($expense->expense_items)->map(fn ($item) => ($item['particular'] ?? '').': '.($item['amount'] ?? 0))->implode('; ')
                : '',
        ];
    }
}
