<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Donation Details') }}</h2>
            <div class="flex flex-wrap items-center gap-2">
                <x-receipt-pdf :donation="$donation" label="Download PDF" class="temple-btn !h-9 bg-gradient-to-r from-temple-maroon to-red-800 text-white hover:from-red-900 hover:to-red-950 border-0" />
                <x-whatsapp-share :donation="$donation" class="temple-btn !h-9 bg-green-600 text-white hover:bg-green-700 border-0" />
                <a href="{{ route('donations.edit', $donation) }}" class="temple-btn-secondary !h-9">Edit</a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Book/Receipt No</p>
                        <p class="font-medium text-gray-900">{{ $donation->book_receipt_number }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Date</p>
                        <p class="font-medium text-gray-900">{{ $donation->donation_date->format('d-m-Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Event</p>
                        <p class="font-medium text-gray-900">{{ $donation->festival_label ?: '—' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Donor Name</p>
                        <p class="font-medium text-gray-900">{{ $donation->donor_name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Phone Number</p>
                        <p class="font-medium text-gray-900">{{ $donation->phone ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Flat No.</p>
                        <p class="font-medium text-gray-900">{{ $donation->flat_no ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Mode</p>
                        <p class="font-medium text-gray-900">{{ $donation->payment_method }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Amount</p>
                        <p class="text-2xl font-bold text-green-700">₹{{ number_format($donation->amount, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Reference No.</p>
                        <p class="font-medium text-gray-900">{{ $donation->reference_number ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Donation Amount With</p>
                        <p class="font-medium text-gray-900">{{ $donation->donation_amount_with ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Amount Given To Treasurer</p>
                        <p class="font-medium text-gray-900">{{ $donation->amount_given_to_treasurer ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Collection By</p>
                        <p class="font-medium text-gray-900">{{ $donation->collection_by ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Recorded By</p>
                        <p class="font-medium text-gray-900">{{ $donation->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">WhatsApp Shares</p>
                        <p class="font-medium text-gray-900">
                            <span data-donation-share-count="{{ $donation->id }}" class="temple-badge-green">{{ $donation->whatsapp_share_count }}</span>
                        </p>
                    </div>
                </div>
                @if ($donation->remarks)
                    <div>
                        <p class="text-sm text-gray-500">Remarks</p>
                        <p class="text-gray-900">{{ $donation->remarks }}</p>
                    </div>
                @endif
                <div class="pt-4 flex flex-wrap items-center gap-4">
                    <x-receipt-pdf :donation="$donation" label="Download PDF Receipt" class="temple-btn !h-10 bg-gradient-to-r from-temple-maroon to-red-800 text-white hover:from-red-900 hover:to-red-950 border-0" />
                    <x-whatsapp-share :donation="$donation" class="temple-btn !h-10 bg-green-600 text-white hover:bg-green-700 border-0" />
                    <a href="{{ route('donations.index') }}" class="text-orange-600 hover:text-orange-800 font-medium">← Back to donations</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
