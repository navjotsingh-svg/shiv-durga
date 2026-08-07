<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-temple-600 mb-1">Expense Details</p>
                <h2 class="text-2xl font-bold text-stone-800 leading-tight">{{ $expense->voucher_number }}</h2>
            </div>
            <a href="{{ route('expenses.edit', $expense) }}" class="temple-btn-secondary">Edit</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="temple-card">
                <div class="temple-card-body space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div>
                            <p class="temple-label">Voucher Number</p>
                            <p class="mt-1 font-semibold text-temple-800">{{ $expense->voucher_number }}</p>
                        </div>
                        <div>
                            <p class="temple-label">Date</p>
                            <p class="mt-1 font-medium text-stone-900">{{ $expense->expense_date->format('d M Y') }}</p>
                        </div>
                        <div>
                            <p class="temple-label">Category</p>
                            <p class="mt-1"><span class="temple-badge-amber">{{ $expense->category_label }}</span></p>
                        </div>
                        <div>
                            <p class="temple-label">Event</p>
                            <p class="mt-1"><span class="temple-badge-amber">{{ $expense->festival_label ?: '—' }}</span></p>
                        </div>
                        <div class="md:col-span-2 lg:col-span-3">
                            <p class="temple-label">Particular</p>
                            <p class="mt-1 font-medium text-stone-900">{{ $expense->particular }}</p>
                        </div>
                        @if ($expense->hasItemizedDetails())
                            <div class="md:col-span-2 lg:col-span-3">
                                <p class="temple-label mb-2">Item Breakdown</p>
                                <div class="rounded-xl border border-orange-100 overflow-hidden">
                                    <table class="w-full text-sm">
                                        <thead class="bg-orange-50/80">
                                            <tr>
                                                <th class="px-4 py-2 text-left font-semibold text-stone-600">Item</th>
                                                <th class="px-4 py-2 text-right font-semibold text-stone-600">Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($expense->expense_items as $item)
                                                <tr class="border-t border-orange-50">
                                                    <td class="px-4 py-2 text-stone-800">{{ $item['particular'] ?? '—' }}</td>
                                                    <td class="px-4 py-2 text-right font-semibold text-stone-900">₹{{ number_format((float) ($item['amount'] ?? 0), 2) }}</td>
                                                </tr>
                                            @endforeach
                                            <tr class="border-t border-orange-100 bg-stone-50/80">
                                                <td class="px-4 py-2 font-bold text-stone-800">Total</td>
                                                <td class="px-4 py-2 text-right font-bold text-red-700">₹{{ number_format($expense->amount, 2) }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                        <div>
                            <p class="temple-label">Bill Date</p>
                            <p class="mt-1 font-medium text-stone-900">{{ $expense->bill_date?->format('d M Y') ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="temple-label">Amount</p>
                            <p class="mt-1 text-2xl font-bold text-red-700">₹{{ number_format($expense->amount, 2) }}</p>
                        </div>
                        <div>
                            <p class="temple-label">Payment Mode</p>
                            <p class="mt-1"><span class="temple-badge-amber">{{ $expense->payment_method ?? '—' }}</span></p>
                        </div>
                        <div>
                            <p class="temple-label">Payment Status</p>
                            <p class="mt-1">
                                @if ($expense->is_paid)
                                    <span class="temple-badge-green">Paid</span>
                                @else
                                    <span class="temple-badge-slate">Unpaid</span>
                                @endif
                            </p>
                        </div>
                        <div>
                            <p class="temple-label">Recorded By</p>
                            <p class="mt-1 font-medium text-stone-900">{{ $expense->user->name }}</p>
                        </div>
                        @if ($expense->remarks)
                            <div class="md:col-span-2 lg:col-span-3">
                                <p class="temple-label">Remarks</p>
                                <p class="mt-1 font-medium text-stone-900 whitespace-pre-line">{{ $expense->remarks }}</p>
                            </div>
                        @endif
                    </div>

                    @if ($expense->hasBillPhotos())
                        <div id="bill-photos">
                            <p class="temple-label mb-3">Bill Photos ({{ count($expense->billPhotosList()) }})</p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach ($expense->billPhotosList() as $index => $photo)
                                    <a href="{{ $expense->billPhotoRoute($photo) }}" target="_blank" class="block group">
                                        <img src="{{ $expense->billPhotoRoute($photo) }}" alt="Bill photo {{ $index + 1 }}"
                                            class="w-full h-48 rounded-xl border border-orange-100 object-cover shadow-sm group-hover:shadow-md transition">
                                        <p class="mt-2 text-xs font-semibold text-temple-700 text-center">Photo {{ $index + 1 }}</p>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="pt-4 border-t border-orange-100">
                        <a href="{{ route('expenses.index') }}" class="text-temple-700 font-semibold hover:underline">← Back to expenses</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
