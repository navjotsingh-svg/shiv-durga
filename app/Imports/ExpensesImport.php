<?php

namespace App\Imports;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Festival;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class ExpensesImport implements ToCollection, WithHeadingRow
{
    public int $imported = 0;

    public int $skipped = 0;

    /** @var array<int, string> */
    public array $errors = [];

    /** @var array<string, true> */
    public array $createdCategories = [];

    /** @var array<string, true> */
    public array $createdFestivals = [];

    public function __construct(private readonly int $userId) {}

    public function collection(Collection $rows): void
    {
        $seenVouchers = [];

        DB::transaction(function () use ($rows, &$seenVouchers) {
            foreach ($rows as $index => $row) {
                $rowNumber = $index + 2;
                $categoryRaw = $this->value($row, ['category']);
                $data = $this->normalizeRow($row);

                if ($this->isEmptyRow($data)) {
                    continue;
                }

                if (blank($data['voucher_number']) || blank($data['particular']) || blank($data['amount']) || blank($data['expense_date'])) {
                    $this->skipped++;
                    $this->errors[] = "Row {$rowNumber}: Voucher Number, Date, Particular, and Amount are required.";

                    continue;
                }

                if (blank($categoryRaw)) {
                    $this->skipped++;
                    $this->errors[] = "Row {$rowNumber}: Category is required.";

                    continue;
                }

                $categoryKey = $this->resolveCategory($categoryRaw);
                $data['category'] = $categoryKey;

                $festivalRaw = $this->value($row, ['event', 'festival']);
                if (filled($festivalRaw)) {
                    $data['festival'] = $this->resolveFestival($festivalRaw);
                }

                $voucher = $data['voucher_number'];

                if (isset($seenVouchers[$voucher])) {
                    $this->skipped++;
                    $this->errors[] = "Row {$rowNumber}: Duplicate Voucher Number '{$voucher}' in file (also on row {$seenVouchers[$voucher]}).";

                    continue;
                }

                if (Expense::where('voucher_number', $voucher)->exists()) {
                    $this->skipped++;
                    $this->errors[] = "Row {$rowNumber}: Voucher Number '{$voucher}' already exists in the system.";

                    continue;
                }

                try {
                    Expense::create([
                        ...$data,
                        'user_id' => $this->userId,
                    ]);

                    $seenVouchers[$voucher] = $rowNumber;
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
            'voucher_number' => $this->value($row, ['voucher_number', 'vouchernumber']),
            'expense_date' => $this->parseDate($this->value($row, ['date', 'expense_date'])),
            'particular' => $this->value($row, ['particular']),
            'category' => null,
            'bill_date' => $this->parseDate($this->value($row, ['bill_date', 'billdate'])),
            'amount' => $this->parseAmount($this->value($row, ['amount'])),
            'payment_method' => $this->value($row, ['payment_mode', 'payment_method', 'mode']),
            'remarks' => $this->value($row, ['remarks', 'remark', 'notes']),
            'expense_items' => $this->parseItemDetails($this->value($row, ['item_details', 'items', 'expense_items'])),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function isEmptyRow(array $data): bool
    {
        return collect($data)->filter(fn ($value) => filled($value))->isEmpty();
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

    private function resolveCategory(string $value): string
    {
        $result = ExpenseCategory::findOrCreate($value);

        if ($result['created']) {
            $this->createdCategories[$result['label']] = true;
        }

        return $result['key'];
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

    /**
     * @return array<int, array{particular: string, amount: float}>|null
     */
    private function parseItemDetails(mixed $value): ?array
    {
        if (blank($value)) {
            return null;
        }

        $items = [];
        $parts = preg_split('/[;|]+/', (string) $value) ?: [];

        foreach ($parts as $part) {
            $part = trim($part);

            if ($part === '') {
                continue;
            }

            if (preg_match('/^(.+?)\s*[:=-]\s*([\d.,]+)$/', $part, $matches)) {
                $amount = $this->parseAmount($matches[2]);

                if ($amount !== null) {
                    $items[] = [
                        'particular' => trim($matches[1]),
                        'amount' => $amount,
                    ];
                }
            }
        }

        return $items !== [] ? $items : null;
    }
}
