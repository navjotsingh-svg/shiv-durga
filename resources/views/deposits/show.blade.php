<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-sky-700 mb-1">Cash Deposit Details</p>
                <h2 class="text-2xl font-bold text-stone-800 leading-tight">{{ $deposit->deposit_date->format('d M Y') }}</h2>
            </div>
            <a href="{{ route('deposits.edit', $deposit) }}" class="temple-btn-secondary">Edit</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="temple-card">
                <div class="temple-card-body space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="temple-label">Deposit Date</p>
                            <p class="mt-1 font-medium text-stone-900">{{ $deposit->deposit_date->format('d M Y') }}</p>
                        </div>
                        <div>
                            <p class="temple-label">Amount Deposited</p>
                            <p class="mt-1 text-2xl font-bold text-sky-700">{{ format_inr($deposit->amount) }}</p>
                        </div>
                        <div>
                            <p class="temple-label">Recorded By</p>
                            <p class="mt-1 font-medium text-stone-900">{{ $deposit->user->name }}</p>
                        </div>
                        @if ($deposit->remarks)
                            <div class="md:col-span-2">
                                <p class="temple-label">Remarks</p>
                                <p class="mt-1 font-medium text-stone-900 whitespace-pre-line">{{ $deposit->remarks }}</p>
                            </div>
                        @endif
                    </div>

                    @if ($deposit->hasSlipPhoto())
                        <div id="slip-photo">
                            <p class="temple-label mb-3">Bank Deposit Slip</p>
                            <a href="{{ $deposit->slipPhotoRoute() }}" target="_blank" class="block max-w-lg group">
                                <img src="{{ $deposit->slipPhotoRoute() }}" alt="Deposit slip"
                                    class="w-full rounded-xl border border-orange-100 object-cover shadow-sm group-hover:shadow-md transition">
                            </a>
                        </div>
                    @endif

                    <div class="pt-4 border-t border-orange-100">
                        <a href="{{ route('deposits.index') }}" class="text-temple-700 font-semibold hover:underline">← Back to cash deposits</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
