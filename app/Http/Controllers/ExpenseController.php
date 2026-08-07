<?php

namespace App\Http\Controllers;

use App\Exports\ExpensesExport;
use App\Exports\ExpensesTemplateExport;
use App\Http\Requests\StoreExpenseRequest;
use App\Http\Requests\UpdateExpenseRequest;
use App\Imports\ExpensesImport;
use App\Models\Expense;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $query = Expense::query()->latest('expense_date')->latest('id');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('voucher_number', 'like', "%{$search}%")
                    ->orWhere('particular', 'like', "%{$search}%");
            });
        }

        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        if ($from = $request->input('from_date')) {
            $query->whereDate('expense_date', '>=', $from);
        }

        if ($to = $request->input('to_date')) {
            $query->whereDate('expense_date', '<=', $to);
        }

        if ($festival = $request->input('festival')) {
            $query->where('festival', $festival);
        }

        $totalAmount = (float) (clone $query)->sum('amount');
        $paidTotal = (float) (clone $query)->where('is_paid', true)->sum('amount');
        $unpaidTotal = (float) (clone $query)->where('is_paid', false)->sum('amount');
        $perPage = per_page_limit();
        $expenses = $query->paginate($perPage)->withQueryString();

        return view('expenses.index', compact('expenses', 'totalAmount', 'paidTotal', 'unpaidTotal', 'perPage'));
    }

    public function create(): View
    {
        return view('expenses.create');
    }

    public function store(StoreExpenseRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['bill_photos', 'remove_bill_photos', 'entry_mode']);
        $data['is_paid'] = $request->boolean('is_paid');
        $data['bill_photos'] = $this->storeBillPhotos($request->file('bill_photos', []));
        $data['user_id'] = $request->user()->id;

        Expense::create($data);

        return redirect()->route('expenses.index')
            ->with('success', 'Expense recorded successfully.');
    }

    public function show(Expense $expense): View
    {
        return view('expenses.show', compact('expense'));
    }

    public function edit(Expense $expense): View
    {
        return view('expenses.edit', compact('expense'));
    }

    public function update(UpdateExpenseRequest $request, Expense $expense): RedirectResponse
    {
        $data = $request->safe()->except(['bill_photos', 'remove_bill_photos', 'entry_mode']);
        $data['is_paid'] = $request->boolean('is_paid');
        $data['bill_photos'] = $this->syncBillPhotos(
            $expense,
            $request->file('bill_photos', []),
            $request->input('remove_bill_photos', [])
        );

        $expense->update($data);

        return redirect()->route('expenses.index')
            ->with('success', 'Expense updated successfully.');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        $this->deleteBillPhotos($expense->billPhotosList());
        $expense->delete();

        return redirect()->route('expenses.index')
            ->with('success', 'Expense deleted successfully.');
    }

    public function importForm(): View
    {
        return view('expenses.import');
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:10240'],
        ]);

        $import = new ExpensesImport($request->user()->id);
        Excel::import($import, $request->file('file'));

        $message = "{$import->imported} expense(s) imported successfully.";

        if ($import->skipped > 0) {
            $message .= " {$import->skipped} row(s) skipped.";
        }

        if ($import->createdCategories !== []) {
            $message .= ' New categories added: '.implode(', ', array_keys($import->createdCategories)).'.';
        }

        if ($import->createdFestivals !== []) {
            $message .= ' New events added: '.implode(', ', array_keys($import->createdFestivals)).'.';
        }

        $redirect = redirect()->route('expenses.index')->with('success', $message);

        if ($import->errors !== []) {
            $redirect->with('import_errors', $import->errors);
        }

        return $redirect;
    }

    public function downloadTemplate(): BinaryFileResponse
    {
        return Excel::download(new ExpensesTemplateExport, 'expenses_bulk_import_template.xlsx');
    }

    public function export(Request $request): BinaryFileResponse
    {
        $query = Expense::query()->latest('expense_date')->latest('id');

        if ($from = $request->input('from_date')) {
            $query->whereDate('expense_date', '>=', $from);
        }

        if ($to = $request->input('to_date')) {
            $query->whereDate('expense_date', '<=', $to);
        }

        if ($festival = $request->input('festival')) {
            $query->where('festival', $festival);
        }

        return Excel::download(new ExpensesExport($query->get()), 'expenses_export.xlsx');
    }

    public function billPhoto(Expense $expense, string $path): Response
    {
        $decodedPath = Expense::decodePhotoPath($path);

        if ($decodedPath === null || ! in_array($decodedPath, $expense->billPhotosList(), true)) {
            abort(404);
        }

        if (! Storage::disk('public')->exists($decodedPath)) {
            abort(404);
        }

        return Storage::disk('public')->response($decodedPath);
    }

    /**
     * @param  array<int, UploadedFile>|null  $files
     * @return array<int, string>|null
     */
    private function storeBillPhotos(?array $files): ?array
    {
        if (blank($files)) {
            return null;
        }

        $paths = [];

        foreach ($files as $file) {
            if ($file instanceof UploadedFile) {
                $paths[] = $file->store('expense-bills', 'public');
            }
        }

        return $paths !== [] ? $paths : null;
    }

    /**
     * @param  array<int, UploadedFile>|null  $newFiles
     * @param  array<int, string>  $removePaths
     * @return array<int, string>|null
     */
    private function syncBillPhotos(Expense $expense, ?array $newFiles, array $removePaths): ?array
    {
        $photos = $expense->billPhotosList();

        foreach ($removePaths as $path) {
            if (in_array($path, $photos, true)) {
                $this->deleteBillPhotos([$path]);
                $photos = array_values(array_filter($photos, fn ($stored) => $stored !== $path));
            }
        }

        if (filled($newFiles)) {
            $photos = array_merge($photos, $this->storeBillPhotos($newFiles) ?? []);
        }

        return $photos !== [] ? $photos : null;
    }

    /**
     * @param  array<int, string>  $paths
     */
    private function deleteBillPhotos(array $paths): void
    {
        foreach ($paths as $path) {
            if ($path && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }
    }
}
