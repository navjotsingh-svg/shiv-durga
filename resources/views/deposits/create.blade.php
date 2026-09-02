<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('deposits.index') }}" class="inline-flex items-center gap-1 text-sm text-temple-600 hover:text-temple-800 font-medium mb-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    Back to Cash Deposits
                </a>
                <p class="text-xs font-semibold uppercase tracking-widest text-sky-700 mb-1">New Entry</p>
                <h2 class="text-2xl font-bold text-stone-800 leading-tight">{{ __('Record Cash Deposit') }}</h2>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-flash-messages />

            <div class="temple-card">
                <div class="px-6 py-4 border-b border-orange-100 bg-gradient-to-r from-sky-50/80 to-blue-50/50">
                    <p class="text-sm text-stone-600">
                        Record cash deposited in the bank. Slip photo and remarks are optional.
                    </p>
                </div>

                <div class="temple-card-body">
                    <form method="POST" action="{{ route('deposits.store') }}" enctype="multipart/form-data">
                        @csrf
                        @include('deposits._form')

                        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3 mt-8 pt-6 border-t border-orange-100">
                            <a href="{{ route('deposits.index') }}" class="temple-btn-secondary w-full sm:w-auto justify-center">Cancel</a>
                            <button type="submit" class="temple-btn w-full sm:w-auto justify-center bg-gradient-to-r from-sky-600 to-sky-700 text-white hover:from-sky-700 hover:to-sky-800">
                                Save Cash Deposit
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
