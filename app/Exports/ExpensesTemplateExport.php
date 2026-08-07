<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExpensesTemplateExport implements FromCollection, WithHeadings
{
    public function collection(): Collection
    {
        return collect([
            [
                'VCH-0101',
                '03-08-2026',
                'Almond, Oil, Fruits',
                'Pooja Supplies',
                'Diwali',
                '02-08-2026',
                1800,
                'Cash',
                'Paid to vendor',
                'Almond: 500; Oil: 300; Fruits: 1000',
            ],
            [
                'VCH-0102',
                '03-08-2026',
                'Electricity Bill - July',
                'Utilities (Electricity, Water)',
                '',
                '',
                3200,
                'UPI',
                '',
                '',
            ],
        ]);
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
}
