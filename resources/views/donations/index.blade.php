<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-temple-600 mb-1">Temple Register</p>
                <h2 class="text-2xl font-bold text-stone-800 leading-tight">{{ __('Donations') }}</h2>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('donations.import') }}" class="temple-btn-info">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    Bulk Import
                </a>
                <a href="{{ route('donations.export', request()->query()) }}" class="temple-btn-secondary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Export
                </a>
                <a href="{{ route('donations.create') }}" class="temple-btn-success">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add Donation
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
                                <div class="sm:col-span-2 xl:col-span-4">
                                    <label for="search" class="temple-label">Search</label>
                                    <input id="search" name="search" type="text" class="temple-input"
                                        value="{{ request('search') }}" placeholder="Name, phone, flat, receipt..." />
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
                                <div class="sm:col-span-2 xl:col-span-2 flex flex-wrap gap-2">
                                    <button type="submit" class="temple-btn-muted flex-1 sm:flex-none">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707l-6.414 6.414A1 1 0 0013 13.414V19a1 1 0 01-1.447.894l-2-1A1 1 0 019 18v-5.586a1 1 0 00-.293-.707L2.293 6.707A1 1 0 012 6V4z"/></svg>
                                        Filter
                                    </button>
                                    <a href="{{ route('donations.index') }}" class="temple-btn-secondary flex-1 sm:flex-none">Reset</a>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div class="temple-stat-pill">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Filtered Total: ₹{{ number_format($totalAmount, 2) }}
                        </div>
                        <p class="text-sm text-stone-500">{{ $donations->total() }} record(s) found</p>
                    </div>

                    <div class="temple-table-wrap">
                        <table class="temple-table">
                            <thead>
                                <tr>
                                    <th>Book/Receipt No</th>
                                    <th>Date</th>
                                    <th>Event</th>
                                    <th>Donor Name</th>
                                    <th>Phone</th>
                                    <th>Flat No.</th>
                                    <th>Mode</th>
                                    <th class="is-right">Amount</th>
                                    <th>Reference No.</th>
                                    <th>Donation With</th>
                                    <th>Treasurer</th>
                                    <th>Collection By</th>
                                    <th>Remarks</th>
                                    <th>Shared</th>
                                    <th class="is-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($donations as $donation)
                                    <tr>
                                        <td class="font-semibold text-temple-800">{{ $donation->book_receipt_number }}</td>
                                        <td class="whitespace-nowrap">{{ $donation->donation_date->format('d M Y') }}</td>
                                        <td>
                                            @if ($donation->festival)
                                                <span class="temple-badge-amber">{{ $donation->festival_label }}</span>
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td class="font-medium text-stone-900">{{ $donation->donor_name }}</td>
                                        <td>{{ $donation->phone ?? '—' }}</td>
                                        <td>{{ $donation->flat_no ?? '—' }}</td>
                                        <td><span class="temple-badge-amber">{{ $donation->payment_method }}</span></td>
                                        <td class="text-right font-bold text-emerald-700 whitespace-nowrap">₹{{ number_format($donation->amount, 2) }}</td>
                                        <td>{{ $donation->reference_number ?? '—' }}</td>
                                        <td>{{ $donation->donation_amount_with ?? '—' }}</td>
                                        <td>
                                            @if ($donation->amount_given_to_treasurer === 'Yes')
                                                <span class="temple-badge-green">Yes</span>
                                            @elseif ($donation->amount_given_to_treasurer === 'No')
                                                <span class="temple-badge-slate">No</span>
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td>{{ $donation->collection_by ?? '—' }}</td>
                                        <td class="max-w-[10rem] truncate" title="{{ $donation->remarks }}">{{ $donation->remarks ?? '—' }}</td>
                                        <td class="whitespace-nowrap">
                                            <span data-donation-share-count="{{ $donation->id }}" class="temple-badge-green">{{ $donation->whatsapp_share_count }}</span>
                                        </td>
                                        <td class="text-right whitespace-nowrap">
                                            <div class="inline-flex flex-wrap justify-end gap-1">
                                                <x-receipt-pdf :donation="$donation" label="Receipt" />
                                                <x-whatsapp-share :donation="$donation" label="Share" />
                                                <a href="{{ route('donations.show', $donation) }}" class="temple-action-link text-temple-700 hover:bg-orange-100">View</a>
                                                <a href="{{ route('donations.edit', $donation) }}" class="temple-action-link text-sky-700 hover:bg-sky-50">Edit</a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="14" class="py-16 text-center">
                                            <div class="text-stone-400">
                                                <svg class="mx-auto h-12 w-12 mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                <p class="font-medium text-stone-500">No donations found</p>
                                                <p class="text-sm mt-1">Try adjusting filters or add a new donation</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($donations->hasPages())
                        <div class="pt-2 border-t border-orange-100">{{ $donations->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
