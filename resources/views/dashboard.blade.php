<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-temple-600 mb-1">Temple Overview</p>
            <h2 class="text-2xl font-bold text-stone-800 leading-tight">{{ __('Dashboard') }}</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-flash-messages />

            <div class="temple-card">
                <div class="temple-card-body">
                    <form method="GET" action="{{ route('dashboard') }}">
                        <div class="temple-filter-panel !p-4 sm:!p-5">
                            <div class="flex flex-col sm:flex-row sm:items-end gap-3">
                                <div class="flex-1 min-w-0">
                                    <label for="month" class="temple-label">Filter by month</label>
                                    <input id="month" type="month" name="month" value="{{ $month }}"
                                        class="temple-input w-full"
                                        onchange="this.form.submit()">
                                </div>
                                <div class="flex gap-2 w-full sm:w-auto">
                                    @if ($month)
                                        <a href="{{ route('dashboard') }}" class="temple-btn-secondary flex-1 sm:flex-none justify-center">
                                            All Time
                                        </a>
                                    @else
                                        <span class="inline-flex items-center justify-center flex-1 sm:flex-none rounded-lg border border-emerald-200 bg-emerald-50 px-4 h-10 text-sm font-semibold text-emerald-800">
                                            Showing all time
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">
                <div class="temple-stat-card border-l-4 border-emerald-500">
                    <div>
                        <p class="temple-label">Total Donations</p>
                        <p class="mt-3 temple-amount-lg text-emerald-700">{{ format_inr($totalDonations) }}</p>
                    </div>
                    <p class="mt-3 text-xs text-stone-500">
                        {{ $periodLabel }}
                        · {{ $donationCount }} {{ Str::plural('entry', $donationCount) }}
                    </p>
                </div>

                <div class="temple-stat-card border-l-4 border-red-500">
                    <div>
                        <p class="temple-label">Total Expenses</p>
                        <p class="mt-3 temple-amount-lg text-red-700">{{ format_inr($totalExpenses) }}</p>
                    </div>
                    <p class="mt-3 text-xs text-stone-500">
                        {{ $periodLabel }}
                        · {{ $expenseCount }} {{ Str::plural('entry', $expenseCount) }}
                    </p>
                </div>

                <div class="temple-stat-card border-l-4 border-sky-500">
                    <div>
                        <p class="temple-label">Cash Deposits</p>
                        <p class="mt-3 temple-amount-lg text-sky-700">{{ format_inr($totalDeposits) }}</p>
                    </div>
                    <p class="mt-3 text-xs text-stone-500">
                        {{ $periodLabel }}
                        · {{ $depositCount }} {{ Str::plural('entry', $depositCount) }}
                    </p>
                </div>

                <div class="temple-stat-card border-l-4 border-temple-500">
                    <div>
                        <p class="temple-label">Net Balance</p>
                        <p class="mt-3 temple-amount-lg {{ $balance >= 0 ? 'text-temple-700' : 'text-red-700' }}">
                            {{ format_inr($balance) }}
                        </p>
                    </div>
                    <p class="mt-3 text-xs text-stone-500">{{ $periodLabel }} · Donations − Expenses − Cash Deposits</p>
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('donations.create') }}" class="temple-btn-success">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Record Donation
                </a>
                <a href="{{ route('expenses.create') }}" class="temple-btn bg-gradient-to-r from-red-600 to-red-700 text-white hover:from-red-700 hover:to-red-800">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Record Expense
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="temple-card">
                    <div class="px-5 sm:px-6 py-4 border-b border-orange-100 flex justify-between items-center gap-3">
                        <h3 class="text-lg font-semibold text-stone-800">Recent Donations</h3>
                        <a href="{{ route('donations.index') }}" class="text-sm font-semibold text-temple-700 hover:text-temple-900 whitespace-nowrap">View all</a>
                    </div>
                    <div class="divide-y divide-orange-50">
                        @forelse ($recentDonations as $donation)
                            <div class="px-5 sm:px-6 py-4 flex items-center justify-between gap-4">
                                <div class="min-w-0">
                                    <p class="font-medium text-stone-800 truncate">{{ $donation->donor_name }}</p>
                                    <p class="text-sm text-stone-500 truncate">{{ $donation->donation_date->format('d M Y') }} · {{ $donation->payment_method }}</p>
                                </div>
                                <p class="temple-amount text-emerald-700">{{ format_inr($donation->amount) }}</p>
                            </div>
                        @empty
                            <p class="px-5 sm:px-6 py-8 text-center text-stone-500">No donations yet.</p>
                        @endforelse
                    </div>
                </div>

                <div class="temple-card">
                    <div class="px-5 sm:px-6 py-4 border-b border-orange-100 flex justify-between items-center gap-3">
                        <h3 class="text-lg font-semibold text-stone-800">Recent Expenses</h3>
                        <a href="{{ route('expenses.index') }}" class="text-sm font-semibold text-temple-700 hover:text-temple-900 whitespace-nowrap">View all</a>
                    </div>
                    <div class="divide-y divide-orange-50">
                        @forelse ($recentExpenses as $expense)
                            <div class="px-5 sm:px-6 py-4 flex items-center justify-between gap-4">
                                <div class="min-w-0">
                                    <p class="font-medium text-stone-800 truncate">{{ $expense->particular }}</p>
                                    <p class="text-sm text-stone-500 truncate">{{ $expense->expense_date->format('d M Y') }} · {{ $expense->category_label }}</p>
                                </div>
                                <p class="temple-amount text-red-700">{{ format_inr($expense->amount) }}</p>
                            </div>
                        @empty
                            <p class="px-5 sm:px-6 py-8 text-center text-stone-500">No expenses yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="temple-card">
                    <div class="temple-card-body">
                        <h3 class="text-lg font-semibold text-stone-800 mb-4">Donations by Mode</h3>
                        @forelse ($donationsByMode as $mode => $total)
                            <div class="temple-breakdown-row">
                                <span class="temple-breakdown-label">{{ $mode }}</span>
                                <span class="temple-breakdown-value text-emerald-700">{{ format_inr($total) }}</span>
                            </div>
                        @empty
                            <p class="text-stone-500 text-sm">No data{{ $month ? ' for this month' : '' }}.</p>
                        @endforelse
                    </div>
                </div>

                <div class="temple-card">
                    <div class="temple-card-body">
                        <h3 class="text-lg font-semibold text-stone-800 mb-4">Expenses by Category</h3>
                        @forelse ($expensesByCategory as $category => $total)
                            <div class="temple-breakdown-row">
                                <span class="temple-breakdown-label">{{ $expenseCategories[$category] ?? $category }}</span>
                                <span class="temple-breakdown-value text-red-700">{{ format_inr($total) }}</span>
                            </div>
                        @empty
                            <p class="text-stone-500 text-sm">No data{{ $month ? ' for this month' : '' }}.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
