<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-sky-700 mb-1">Bank Register</p>
                <h2 class="text-2xl font-bold text-stone-800 leading-tight">{{ __('Cash Deposits') }}</h2>
                <p class="text-sm text-stone-500 mt-1">Record cash deposited in the bank with date and optional slip photo.</p>
            </div>
            <a href="{{ route('deposits.create') }}" class="temple-btn-primary bg-gradient-to-r from-sky-600 to-sky-700 hover:from-sky-700 hover:to-sky-800">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Cash Deposit
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-flash-messages />

            <div class="temple-card">
                <div class="temple-card-body space-y-6">
                    <div class="temple-filter-panel">
                        <form method="GET">
                            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-12 gap-4 items-end">
                                <div class="xl:col-span-3">
                                    <label for="from_date" class="temple-label">From Date</label>
                                    <input id="from_date" name="from_date" type="date" class="temple-input" value="{{ request('from_date') }}" />
                                </div>
                                <div class="xl:col-span-3">
                                    <label for="to_date" class="temple-label">To Date</label>
                                    <input id="to_date" name="to_date" type="date" class="temple-input" value="{{ request('to_date') }}" />
                                </div>
                                <div class="xl:col-span-2">
                                    <label for="per_page" class="temple-label">Per page</label>
                                    <select id="per_page" name="per_page" class="temple-input" onchange="this.form.submit()">
                                        @foreach ([10, 20, 50, 100] as $limit)
                                            <option value="{{ $limit }}" @selected((int) $perPage === $limit)>{{ $limit }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="xl:col-span-4 flex flex-wrap gap-2">
                                    <button type="submit" class="temple-btn-muted">Filter</button>
                                    <a href="{{ route('deposits.index') }}" class="temple-btn-secondary">Reset</a>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div class="inline-flex items-center gap-2 rounded-full bg-sky-50 border border-sky-200 px-4 py-2 text-sm font-semibold text-sky-800">
                            Total Cash Deposited: {{ format_inr($totalAmount) }}
                        </div>
                        <p class="text-sm text-stone-500">{{ $deposits->total() }} record(s) found</p>
                    </div>

                    <div class="temple-table-wrap">
                        <table class="temple-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th class="is-right">Amount</th>
                                    <th>Slip</th>
                                    <th>Remarks</th>
                                    <th>Recorded By</th>
                                    <th class="is-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($deposits as $deposit)
                                    <tr>
                                        <td class="whitespace-nowrap font-medium text-stone-900">{{ $deposit->deposit_date->format('d M Y') }}</td>
                                        <td class="text-right font-bold text-sky-700 whitespace-nowrap">{{ format_inr($deposit->amount) }}</td>
                                        <td>
                                            @if ($deposit->hasSlipPhoto())
                                                <a href="{{ route('deposits.show', $deposit) }}#slip-photo" class="temple-action-link text-sky-700 hover:bg-sky-50">View slip</a>
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td class="max-w-xs truncate" title="{{ $deposit->remarks }}">{{ $deposit->remarks ?? '—' }}</td>
                                        <td>{{ $deposit->user->name }}</td>
                                        <td class="text-right whitespace-nowrap">
                                            <div class="inline-flex gap-1">
                                                <a href="{{ route('deposits.show', $deposit) }}" class="temple-action-link text-temple-700 hover:bg-orange-100">View</a>
                                                <a href="{{ route('deposits.edit', $deposit) }}" class="temple-action-link text-sky-700 hover:bg-sky-50">Edit</a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-16 text-center text-stone-500">No cash deposits recorded yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($deposits->hasPages())
                        <div class="pt-2 border-t border-orange-100">{{ $deposits->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
