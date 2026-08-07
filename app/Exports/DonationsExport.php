<?php

namespace App\Exports;

use App\Models\Donation;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DonationsExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private readonly ?Collection $donations = null) {}

    public function collection(): Collection
    {
        return $this->donations ?? Donation::query()
            ->orderBy('donation_date')
            ->orderBy('id')
            ->get();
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

    /**
     * @param  Donation  $donation
     */
    public function map($donation): array
    {
        return [
            $donation->book_receipt_number,
            $donation->donation_date->format('d-m-Y'),
            $donation->festival_label,
            $donation->donor_name,
            $donation->phone,
            $donation->flat_no,
            $donation->payment_method,
            $donation->amount,
            $donation->reference_number,
            $donation->donation_amount_with,
            $donation->amount_given_to_treasurer,
            $donation->collection_by,
            $donation->remarks,
        ];
    }
}
