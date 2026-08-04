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
                        <div class="md:col-span-2 lg:col-span-3">
                            <p class="temple-label">Particular</p>
                            <p class="mt-1 font-medium text-stone-900">{{ $expense->particular }}</p>
                        </div>
                        <div>
                            <p class="temple-label">Bill Date</p>
                            <p class="mt-1 font-medium text-stone-900">{{ $expense->bill_date?->format('d M Y') ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="temple-label">Amount</p>
                            <p class="mt-1 text-2xl font-bold text-red-700">₹{{ number_format($expense->amount, 2) }}</p>
                        </div>
                        <div>
                            <p class="temple-label">Recorded By</p>
                            <p class="mt-1 font-medium text-stone-900">{{ $expense->user->name }}</p>
                        </div>
                    </div>

                    @if ($expense->bill_photo)
                        <div>
                            <p class="temple-label mb-2">Bill Photo</p>
                            <a href="{{ $expense->bill_photo_url }}" target="_blank" class="inline-block">
                                <img src="{{ $expense->bill_photo_url }}" alt="Bill photo"
                                    class="max-h-80 rounded-xl border border-orange-100 shadow-sm hover:shadow-md transition">
                            </a>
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
