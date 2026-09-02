<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use App\Models\Donation;
use App\Models\Expense;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $month = $request->input('month');

        $donationsQuery = $this->applyMonthFilter(Donation::query(), 'donation_date', $month);
        $expensesQuery = $this->applyMonthFilter(Expense::query(), 'expense_date', $month);
        $depositsQuery = $this->applyMonthFilter(Deposit::query(), 'deposit_date', $month);

        $totalDonations = (float) (clone $donationsQuery)->sum('amount');
        $totalExpenses = (float) (clone $expensesQuery)->sum('amount');
        $totalDeposits = (float) (clone $depositsQuery)->sum('amount');
        $balance = $totalDonations - $totalExpenses - $totalDeposits;

        $donationCount = (clone $donationsQuery)->count();
        $expenseCount = (clone $expensesQuery)->count();
        $depositCount = (clone $depositsQuery)->count();

        $recentDonations = Donation::latest('donation_date')->latest('id')->take(5)->get();
        $recentExpenses = Expense::latest('expense_date')->latest('id')->take(5)->get();

        $donationsByMode = (clone $donationsQuery)
            ->selectRaw('payment_method, SUM(amount) as total')
            ->groupBy('payment_method')
            ->pluck('total', 'payment_method')
            ->map(fn ($total) => (float) $total)
            ->sortDesc();

        $expensesByCategory = (clone $expensesQuery)
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->pluck('total', 'category')
            ->map(fn ($total) => (float) $total)
            ->sortDesc();

        $periodLabel = $month
            ? \Carbon\Carbon::parse($month.'-01')->format('F Y')
            : 'All time';

        return view('dashboard', compact(
            'month',
            'periodLabel',
            'totalDonations',
            'totalExpenses',
            'totalDeposits',
            'balance',
            'donationCount',
            'expenseCount',
            'depositCount',
            'recentDonations',
            'recentExpenses',
            'donationsByMode',
            'expensesByCategory',
        ));
    }

    private function applyMonthFilter(Builder $query, string $dateColumn, ?string $month): Builder
    {
        if (blank($month) || ! preg_match('/^\d{4}-\d{2}$/', $month)) {
            return $query;
        }

        [$year, $monthNum] = explode('-', $month);

        return $query
            ->whereYear($dateColumn, $year)
            ->whereMonth($dateColumn, $monthNum);
    }
}
