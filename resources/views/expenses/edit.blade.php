<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('expenses.index') }}" class="inline-flex items-center gap-1 text-sm text-temple-600 hover:text-temple-800 font-medium mb-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    Back to Expenses
                </a>
                <p class="text-xs font-semibold uppercase tracking-widest text-red-600 mb-1">Edit Entry</p>
                <h2 class="text-2xl font-bold text-stone-800 leading-tight">{{ $expense->voucher_number }}</h2>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <x-flash-messages />

            <div class="temple-card">
                <div class="px-6 py-4 border-b border-orange-100 bg-gradient-to-r from-red-50/80 to-orange-50/50">
                    <p class="text-sm text-stone-600">
                        Update expense details below. Upload a new bill photo only if you want to replace the existing one.
                    </p>
                </div>

                <div class="temple-card-body">
                    <form method="POST" action="{{ route('expenses.update', $expense) }}" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        @include('expenses._form', ['expense' => $expense])

                        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3 mt-8 pt-6 border-t border-orange-100">
                            <a href="{{ route('expenses.index') }}" class="temple-btn-secondary w-full sm:w-auto justify-center">Cancel</a>
                            <button type="submit" class="temple-btn w-full sm:w-auto justify-center bg-gradient-to-r from-red-600 to-red-700 text-white hover:from-red-700 hover:to-red-800">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Update Expense
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
