<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExpenseCategoryRequest;
use App\Http\Requests\UpdateExpenseCategoryRequest;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = ExpenseCategory::query()->orderBy('label');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('label', 'like', "%{$search}%")
                    ->orWhere('key', 'like', "%{$search}%");
            });
        }

        $categories = $query->get();

        $expenseStats = Expense::query()
            ->selectRaw('category, COUNT(*) as count, COALESCE(SUM(amount), 0) as total')
            ->whereNotNull('category')
            ->groupBy('category')
            ->get()
            ->keyBy('category');

        $categories = $categories->map(function (ExpenseCategory $category) use ($expenseStats) {
            $expenses = $expenseStats->get($category->key);

            return [
                'category' => $category,
                'expenses_count' => (int) ($expenses->count ?? 0),
                'expenses_total' => (float) ($expenses->total ?? 0),
            ];
        });

        $grandExpensesTotal = $expenseStats->sum('total');

        return view('expense-categories.index', compact('categories', 'grandExpensesTotal'));
    }

    public function create(): View
    {
        return view('expense-categories.create');
    }

    public function store(StoreExpenseCategoryRequest $request): RedirectResponse
    {
        ExpenseCategory::create([
            'label' => $request->validated('label'),
            'key' => ExpenseCategory::generateUniqueKey($request->validated('label')),
        ]);

        return redirect()->route('expense-categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function edit(ExpenseCategory $expenseCategory): View
    {
        return view('expense-categories.edit', ['category' => $expenseCategory]);
    }

    public function update(UpdateExpenseCategoryRequest $request, ExpenseCategory $expenseCategory): RedirectResponse
    {
        $expenseCategory->update($request->validated());

        return redirect()->route('expense-categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(ExpenseCategory $expenseCategory): RedirectResponse
    {
        if ($expenseCategory->isInUse()) {
            return redirect()->route('expense-categories.index')
                ->with('error', 'Cannot delete this category because it is linked to expenses.');
        }

        $expenseCategory->delete();

        return redirect()->route('expense-categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}
