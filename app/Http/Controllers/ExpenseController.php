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
        $query = Expense::query()->orderBy('expense_date')->orderBy('id');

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

        $totalAmount = (clone $query)->sum('amount');
        $expenses = $query->paginate(20)->withQueryString();

        return view('expenses.index', compact('expenses', 'totalAmount'));
    }

    public function create(): View
    {
        return view('expenses.create');
    }

    public function store(StoreExpenseRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('bill_photo');
        $data['bill_photo'] = $this->storeBillPhoto($request->file('bill_photo'));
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
        $data = $request->safe()->except('bill_photo');

        if ($request->hasFile('bill_photo')) {
            $this->deleteBillPhoto($expense->bill_photo);
            $data['bill_photo'] = $this->storeBillPhoto($request->file('bill_photo'));
        }

        $expense->update($data);

        return redirect()->route('expenses.index')
            ->with('success', 'Expense updated successfully.');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        $this->deleteBillPhoto($expense->bill_photo);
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
        $query = Expense::query()->orderBy('expense_date')->orderBy('id');

        if ($from = $request->input('from_date')) {
            $query->whereDate('expense_date', '>=', $from);
        }

        if ($to = $request->input('to_date')) {
            $query->whereDate('expense_date', '<=', $to);
        }

        return Excel::download(new ExpensesExport($query->get()), 'expenses_export.xlsx');
    }

    public function billPhoto(Expense $expense): Response
    {
        if (! $expense->bill_photo || ! Storage::disk('public')->exists($expense->bill_photo)) {
            abort(404);
        }

        return Storage::disk('public')->response($expense->bill_photo);
    }

    private function storeBillPhoto(?UploadedFile $file): ?string
    {
        if (! $file) {
            return null;
        }

        return $file->store('expense-bills', 'public');
    }

    private function deleteBillPhoto(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
