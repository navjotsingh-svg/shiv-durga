<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFestivalRequest;
use App\Http\Requests\UpdateFestivalRequest;
use App\Models\Donation;
use App\Models\Expense;
use App\Models\Festival;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FestivalController extends Controller
{
    public function index(Request $request): View
    {
        $query = Festival::query()->orderBy('label');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('label', 'like', "%{$search}%")
                    ->orWhere('key', 'like', "%{$search}%");
            });
        }

        $festivals = $query->get();

        $donationStats = Donation::query()
            ->selectRaw('festival, COUNT(*) as count, COALESCE(SUM(amount), 0) as total')
            ->whereNotNull('festival')
            ->groupBy('festival')
            ->get()
            ->keyBy('festival');

        $expenseStats = Expense::query()
            ->selectRaw('festival, COUNT(*) as count, COALESCE(SUM(amount), 0) as total')
            ->whereNotNull('festival')
            ->groupBy('festival')
            ->get()
            ->keyBy('festival');

        $festivals = $festivals->map(function (Festival $festival) use ($donationStats, $expenseStats) {
            $donations = $donationStats->get($festival->key);
            $expenses = $expenseStats->get($festival->key);

            return [
                'festival' => $festival,
                'donations_count' => (int) ($donations->count ?? 0),
                'donations_total' => (float) ($donations->total ?? 0),
                'expenses_count' => (int) ($expenses->count ?? 0),
                'expenses_total' => (float) ($expenses->total ?? 0),
            ];
        });

        $grandDonationsTotal = $donationStats->sum('total');
        $grandExpensesTotal = $expenseStats->sum('total');

        return view('festivals.index', compact('festivals', 'grandDonationsTotal', 'grandExpensesTotal'));
    }

    public function create(): View
    {
        return view('festivals.create');
    }

    public function store(StoreFestivalRequest $request): RedirectResponse
    {
        Festival::create([
            'label' => $request->validated('label'),
            'key' => Festival::generateUniqueKey($request->validated('label')),
        ]);

        return redirect()->route('festivals.index')
            ->with('success', 'Event created successfully.');
    }

    public function edit(Festival $festival): View
    {
        return view('festivals.edit', compact('festival'));
    }

    public function update(UpdateFestivalRequest $request, Festival $festival): RedirectResponse
    {
        $festival->update($request->validated());

        return redirect()->route('festivals.index')
            ->with('success', 'Event updated successfully.');
    }

    public function destroy(Festival $festival): RedirectResponse
    {
        if ($festival->isInUse()) {
            return redirect()->route('festivals.index')
                ->with('error', 'Cannot delete this event because it is linked to donations or expenses.');
        }

        $festival->delete();

        return redirect()->route('festivals.index')
            ->with('success', 'Event deleted successfully.');
    }
}
