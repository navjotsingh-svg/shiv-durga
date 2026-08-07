<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-temple-600 mb-1">Temple Register</p>
                <h2 class="text-2xl font-bold text-stone-800 leading-tight">{{ __('Expenses') }}</h2>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('expenses.import') }}" class="temple-btn-info">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    Bulk Import
                </a>
                <a href="{{ route('expenses.export', request()->query()) }}" class="temple-btn-secondary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Export
                </a>
                <a href="{{ route('expenses.create') }}" class="temple-btn-primary bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add Expense
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-[100rem] mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash-messages />

            @if (session('import_errors'))
                <div class="rounded-xl bg-amber-50 border border-amber-200 p-4 text-sm text-amber-900 shadow-sm">
                    <p class="font-semibold mb-2">Import issues</p>
                    <ul class="list-disc list-inside space-y-1 max-h-48 overflow-y-auto">
                        @foreach (session('import_errors') as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="temple-card">
                <div class="temple-card-body space-y-6">
                    <div class="temple-filter-panel">
                        <form method="GET">
                            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-12 gap-4 items-end">
                                <div class="sm:col-span-2 xl:col-span-3">
                                    <label for="search" class="temple-label">Search</label>
                                    <input id="search" name="search" type="text" class="temple-input"
                                        value="{{ request('search') }}" placeholder="Voucher no, particular..." />
                                </div>
                                <div class="xl:col-span-2">
                                    <label for="category" class="temple-label">Category</label>
                                    <select id="category" name="category" class="temple-input">
                                        <option value="">All</option>
                                        @foreach ($expenseCategories as $key => $label)
                                            <option value="{{ $key }}" @selected(request('category') === $key)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="xl:col-span-2">
                                    <label for="festival" class="temple-label">Event</label>
                                    <select id="festival" name="festival" class="temple-input">
                                        <option value="">All</option>
                                        @foreach ($festivals as $key => $label)
                                            <option value="{{ $key }}" @selected(request('festival') === $key)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="xl:col-span-2">
                                    <label for="from_date" class="temple-label">From Date</label>
                                    <input id="from_date" name="from_date" type="date" class="temple-input" value="{{ request('from_date') }}" />
                                </div>
                                <div class="xl:col-span-2">
                                    <label for="to_date" class="temple-label">To Date</label>
                                    <input id="to_date" name="to_date" type="date" class="temple-input" value="{{ request('to_date') }}" />
                                </div>
                                <div class="xl:col-span-1">
                                    <label for="per_page" class="temple-label">Per page</label>
                                    <select id="per_page" name="per_page" class="temple-input" onchange="this.form.submit()">
                                        @foreach ([10, 20, 50, 100] as $limit)
                                            <option value="{{ $limit }}" @selected((int) $perPage === $limit)>{{ $limit }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="sm:col-span-2 xl:col-span-1 flex flex-wrap gap-2">
                                    <button type="submit" class="temple-btn-muted flex-1 sm:flex-none">Filter</button>
                                    <a href="{{ route('expenses.index') }}" class="temple-btn-secondary flex-1 sm:flex-none">Reset</a>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                        <div class="flex flex-wrap gap-3">
                            <div class="inline-flex items-center gap-2 rounded-full bg-red-50 border border-red-200 px-4 py-2 text-sm font-semibold text-red-800">
                                Total: {{ format_inr($totalAmount) }}
                            </div>
                            <div class="inline-flex items-center gap-2 rounded-full bg-emerald-50 border border-emerald-200 px-4 py-2 text-sm font-semibold text-emerald-800">
                                Paid: {{ format_inr($paidTotal) }}
                            </div>
                            <div class="inline-flex items-center gap-2 rounded-full bg-stone-100 border border-stone-200 px-4 py-2 text-sm font-semibold text-stone-700">
                                Unpaid: {{ format_inr($unpaidTotal) }}
                            </div>
                        </div>
                        <p class="text-sm text-stone-500">{{ $expenses->total() }} record(s) found</p>
                    </div>

                    <div class="temple-table-wrap">
                        <table class="temple-table">
                            <thead>
                                <tr>
                                    <th>Voucher Number</th>
                                    <th>Date</th>
                                    <th>Particular</th>
                                    <th>Category</th>
                                    <th>Event</th>
                                    <th>Bill Date</th>
                                    <th>Payment</th>
                                    <th>Status</th>
                                    <th class="is-right">Amount</th>
                                    <th>Bill Photos</th>
                                    <th class="is-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($expenses as $expense)
                                    <tr>
                                        <td class="font-semibold text-temple-800">{{ $expense->voucher_number }}</td>
                                        <td class="whitespace-nowrap">{{ $expense->expense_date->format('d M Y') }}</td>
                                        <td class="font-medium text-stone-900 max-w-xs truncate" title="{{ $expense->particular }}">{{ $expense->particular }}</td>
                                        <td><span class="temple-badge-amber">{{ $expense->category_label }}</span></td>
                                        <td>
                                            @if ($expense->festival)
                                                <span class="temple-badge-amber">{{ $expense->festival_label }}</span>
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap">{{ $expense->bill_date?->format('d M Y') ?? '—' }}</td>
                                        <td><span class="temple-badge-amber">{{ $expense->payment_method ?? '—' }}</span></td>
                                        <td>
                                            @if ($expense->is_paid)
                                                <span class="temple-badge-green">Paid</span>
                                            @else
                                                <span class="temple-badge-slate">Unpaid</span>
                                            @endif
                                        </td>
                                        <td class="text-right font-bold text-red-700 whitespace-nowrap">₹{{ number_format($expense->amount, 2) }}</td>
                                        <td>
                                            @if ($expense->hasBillPhotos())
                                                <a href="{{ route('expenses.show', $expense) }}#bill-photos" class="temple-action-link text-temple-700 hover:bg-orange-100">
                                                    {{ count($expense->billPhotosList()) }} photo(s)
                                                </a>
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td class="text-right whitespace-nowrap">
                                            <div class="inline-flex gap-1">
                                                <a href="{{ route('expenses.show', $expense) }}" class="temple-action-link text-temple-700 hover:bg-orange-100">View</a>
                                                <a href="{{ route('expenses.edit', $expense) }}" class="temple-action-link text-sky-700 hover:bg-sky-50">Edit</a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11" class="py-16 text-center text-stone-500">No expenses found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($expenses->hasPages())
                        <div class="pt-2 border-t border-orange-100">{{ $expenses->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
