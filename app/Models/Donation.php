<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    protected $fillable = [
        'donor_name',
        'phone',
        'flat_no',
        'amount',
        'donation_date',
        'payment_method',
        'reference_number',
        'book_receipt_number',
        'donation_amount_with',
        'amount_given_to_treasurer',
        'collection_by',
        'remarks',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'donation_date' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function whatsappShareMessage(): string
    {
        $lines = [
            '🙏 *'.config('app.name').' - Donation Receipt*',
            '',
            '*Book/Receipt No:* '.$this->book_receipt_number,
            '*Date:* '.$this->donation_date->format('d-m-Y'),
            '*Donor Name:* '.$this->donor_name,
            '*Amount:* '.format_inr($this->amount),
            '*Mode:* '.$this->payment_method,
        ];

        if (filled($this->phone)) {
            $lines[] = '*Phone:* '.$this->phone;
        }

        if (filled($this->flat_no)) {
            $lines[] = '*Flat No:* '.$this->flat_no;
        }

        if (filled($this->reference_number)) {
            $lines[] = '*Reference No:* '.$this->reference_number;
        }

        if (filled($this->donation_amount_with)) {
            $lines[] = '*Donation With:* '.$this->donation_amount_with;
        }

        if (filled($this->amount_given_to_treasurer)) {
            $lines[] = '*Given to Treasurer:* '.$this->amount_given_to_treasurer;
        }

        if (filled($this->collection_by)) {
            $lines[] = '*Collection By:* '.$this->collection_by;
        }

        if (filled($this->remarks)) {
            $lines[] = '*Remarks:* '.$this->remarks;
        }

        $lines[] = '';
        $lines[] = 'Thank you for your generous donation! 🙏';

        return implode("\n", $lines);
    }

    public function whatsappPhone(): ?string
    {
        if (blank($this->phone)) {
            return null;
        }

        $digits = preg_replace('/\D/', '', $this->phone);

        if (strlen($digits) === 10) {
            return '91'.$digits;
        }

        if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
            return $digits;
        }

        return strlen($digits) >= 10 ? $digits : null;
    }

    public function getWhatsappShareUrlAttribute(): string
    {
        $text = urlencode($this->whatsappShareMessage());

        if ($phone = $this->whatsappPhone()) {
            return "https://wa.me/{$phone}?text={$text}";
        }

        return "https://wa.me/?text={$text}";
    }

    public function receiptFilename(): string
    {
        $slug = preg_replace('/[^a-zA-Z0-9_-]+/', '_', $this->book_receipt_number);

        return 'donation-receipt-'.trim($slug, '_').'.pdf';
    }
}
