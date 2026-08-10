<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DonationsTemplateExport implements FromCollection, WithHeadings
{
    public function collection(): Collection
    {
        return collect([
            [
                'SDM/101',
                '03-08-2026',
                'Diwali',
                'Ramesh Kumar',
                '9876543210',
                'A-101',
                'Cash',
                5100,
                'UPI-12345',
                'Flowers',
                'Yes',
                'Volunteer 1',
                'Saturday pooja donation',
            ],
            [
                'SDM/102',
                '03-08-2026',
                '',
                'Sunita Devi',
                '9123456789',
                'B-205',
                'UPI',
                1100,
                '',
                '',
                'No',
                'Volunteer 2',
                '',
            ],
        ]);
    }

    public function headings(): array
    {
        return [
            'Book/Receipt No',
            'Date',
            'Event',
            'Donor Name',
            'Phone Number',
            'Flat No.',
            'Mode',
            'Amount',
            'Reference No.',
            'Donation Amount With',
            'Amount Given To Treasurer',
            'Collection By',
            'Remarks',
        ];
    }
}
