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
        'festival',
        'payment_method',
        'reference_number',
        'book_receipt_number',
        'donation_amount_with',
        'amount_given_to_treasurer',
        'collection_by',
        'remarks',
        'whatsapp_share_count',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'donation_date' => 'date',
            'amount' => 'decimal:2',
            'whatsapp_share_count' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getFestivalLabelAttribute(): string
    {
        return Festival::labelFor($this->festival);
    }

    public function whatsappPhone(): ?string
    {
        if (blank($this->phone)) {
            return null;
        }

        $digits = preg_replace('/\D/', '', trim((string) $this->phone));

        if ($digits === '') {
            return null;
        }

        if (strlen($digits) === 11 && str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        if (strlen($digits) === 10) {
            $digits = '91'.$digits;
        }

        if (strlen($digits) === 13 && str_starts_with($digits, '091')) {
            $digits = substr($digits, 1);
        }

        if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
            return $digits;
        }

        return null;
    }

    public function whatsappShareUrl(): ?string
    {
        if (! $phone = $this->whatsappPhone()) {
            return null;
        }

        return 'https://api.whatsapp.com/send?phone='.$phone;
    }

    public function getWhatsappShareUrlAttribute(): ?string
    {
        return $this->whatsappShareUrl();
    }

    public function receiptFilename(): string
    {
        $slug = preg_replace('/[^a-zA-Z0-9_-]+/', '_', $this->book_receipt_number);

        return 'donation-receipt-'.trim($slug, '_').'.pdf';
    }
}
