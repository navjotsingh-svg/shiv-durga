<?php

namespace App\Imports;

use App\Models\Donation;
use App\Models\Donation;
use App\Models\Festival;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class DonationsImport implements ToCollection, WithHeadingRow
{
    public int $imported = 0;

    public int $skipped = 0;

    /** @var array<int, string> */
    public array $errors = [];

    /** @var array<string, true> */
    public array $createdFestivals = [];

    public function __construct(private readonly int $userId) {}

    public function collection(Collection $rows): void
    {
        $seenReceipts = [];

        DB::transaction(function () use ($rows, &$seenReceipts) {
            foreach ($rows as $index => $row) {
                $rowNumber = $index + 2;
                $data = $this->normalizeRow($row);

                if ($this->isEmptyRow($data)) {
                    continue;
                }

                if (blank($data['book_receipt_number']) || blank($data['donor_name']) || blank($data['amount']) || blank($data['donation_date'])) {
                    $this->skipped++;
                    $this->errors[] = "Row {$rowNumber}: Book/Receipt No, Donor Name, Date, and Amount are required.";

                    continue;
                }

                $receipt = $data['book_receipt_number'];

                if (isset($seenReceipts[$receipt])) {
                    $this->skipped++;
                    $this->errors[] = "Row {$rowNumber}: Duplicate Book/Receipt No '{$receipt}' in file (also on row {$seenReceipts[$receipt]}).";

                    continue;
                }

                if (Donation::where('book_receipt_number', $receipt)->exists()) {
                    $this->skipped++;
                    $this->errors[] = "Row {$rowNumber}: Book/Receipt No '{$receipt}' already exists in the system.";

                    continue;
                }

                $festivalRaw = $this->value($row, ['event', 'festival']);
                if (filled($festivalRaw)) {
                    $data['festival'] = $this->resolveFestival($festivalRaw);
                }

                try {
                    Donation::create([
                        ...$data,
                        'user_id' => $this->userId,
                    ]);

                    $seenReceipts[$receipt] = $rowNumber;
                    $this->imported++;
                } catch (\Throwable $exception) {
                    $this->skipped++;
                    $this->errors[] = "Row {$rowNumber}: {$exception->getMessage()}";
                }
            }
        });
    }

    /**
     * @return array<string, mixed>
     */
    private function normalizeRow(Collection $row): array
    {
        return [
            'book_receipt_number' => $this->value($row, ['bookreceipt_no', 'book_receipt_no', 'bookreceiptno', 'book_receipt_number', 'receipt_number']),
            'donation_date' => $this->parseDate($this->value($row, ['date', 'donation_date'])),
            'donor_name' => $this->value($row, ['donor_name', 'donorname']),
            'phone' => $this->value($row, ['phone_number', 'phone', 'phone_no']),
            'flat_no' => $this->value($row, ['flat_no', 'flatno']),
            'payment_method' => $this->value($row, ['mode', 'payment_method']) ?? 'Cash',
            'amount' => $this->parseAmount($this->value($row, ['amount'])),
            'reference_number' => $this->value($row, ['reference_no', 'reference_number']),
            'donation_amount_with' => $this->value($row, ['donation_amount_with', 'donationamountwith']),
            'amount_given_to_treasurer' => $this->parseYesNo($this->value($row, ['amount_given_to_treasurer', 'amountgiventotreasurer'])),
            'collection_by' => $this->value($row, ['collection_by', 'collectionby']),
            'remarks' => $this->value($row, ['remarks', 'notes']),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function isEmptyRow(array $data): bool
    {
        return collect($data)
            ->except(['payment_method'])
            ->filter(fn ($value) => filled($value))
            ->isEmpty();
    }

    /**
     * @param  array<int, string>  $keys
     */
    private function value(Collection $row, array $keys): mixed
    {
        foreach ($keys as $key) {
            if ($row->has($key) && filled($row->get($key))) {
                return trim((string) $row->get($key));
            }
        }

        return null;
    }

    private function resolveFestival(string $value): string
    {
        $result = Festival::findOrCreate($value);

        if ($result['created']) {
            $this->createdFestivals[$result['label']] = true;
        }

        return $result['key'];
    }

    private function parseDate(mixed $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        if (is_numeric($value)) {
            return Carbon::instance(ExcelDate::excelToDateTimeObject((float) $value))->format('Y-m-d');
        }

        $value = trim((string) $value);

        foreach (['d-m-Y', 'd/m/Y', 'Y-m-d', 'm/d/Y'] as $format) {
            try {
                return Carbon::createFromFormat($format, $value)->format('Y-m-d');
            } catch (\Throwable) {
                continue;
            }
        }

        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }

    private function parseAmount(mixed $value): ?float
    {
        if (blank($value)) {
            return null;
        }

        $amount = (float) preg_replace('/[^\d.\-]/', '', (string) $value);

        return $amount > 0 ? $amount : null;
    }

    private function parseYesNo(mixed $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        $normalized = strtolower(trim((string) $value));

        return match (true) {
            in_array($normalized, ['yes', 'y', '1', 'true'], true) => 'Yes',
            in_array($normalized, ['no', 'n', '0', 'false'], true) => 'No',
            default => in_array($value, ['Yes', 'No'], true) ? $value : null,
        };
    }
}
