<x-app-layout>
    <x-slot name="header">
        <div>
            <a href="{{ route('expenses.index') }}" class="inline-flex items-center gap-1 text-sm text-temple-600 hover:text-temple-800 font-medium mb-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Back to Expenses
            </a>
            <p class="text-xs font-semibold uppercase tracking-widest text-red-600 mb-1">Bulk Import</p>
            <h2 class="text-2xl font-bold text-stone-800 leading-tight">{{ __('Import Expenses') }}</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-flash-messages />

            <div class="temple-card">
                <div class="temple-card-body space-y-6">
                    <div class="rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-900">
                        <p class="font-semibold mb-2">How to bulk import</p>
                        <ol class="list-decimal list-inside space-y-1">
                            <li>Download the Excel template below</li>
                            <li>Fill in your expense rows (replace sample data)</li>
                            <li>Upload the file — all valid rows import at once</li>
                        </ol>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-stone-800 mb-2">Excel column format</h3>
                        <p class="text-sm text-stone-600 mb-3">First row must contain these exact headers:</p>
                        <div class="overflow-x-auto rounded-xl border border-orange-100">
                            <table class="min-w-full text-sm">
                                <thead class="bg-gradient-to-r from-temple-maroon to-red-900 text-white">
                                    <tr>
                                        @foreach (['Voucher Number', 'Date', 'Particular', 'Category', 'Bill Date', 'Amount'] as $heading)
                                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase whitespace-nowrap">{{ $heading }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <div class="mt-4 text-sm text-stone-600 space-y-1">
                            <p><strong>Required:</strong> Voucher Number, Date, Particular, Category, Amount</p>
                            <p><strong>Optional:</strong> Bill Date</p>
                            <p><strong>Date formats:</strong> dd-mm-yyyy, dd/mm/yyyy, or Excel date</p>
                            <p><strong>Category:</strong> Use an existing category or type a new one — new categories are created automatically during import</p>
                            <ul class="list-disc list-inside ml-2 text-stone-500">
                                @foreach ($expenseCategories as $label)
                                    <li>{{ $label }}</li>
                                @endforeach
                            </ul>
                            <p class="pt-2"><strong>Note:</strong> Bill photos cannot be imported via Excel — add them manually after import.</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('expenses.template') }}" class="temple-btn-muted">Download Excel Template</a>
                        <a href="{{ route('expenses.index') }}" class="temple-btn-secondary">Back to Expenses</a>
                    </div>

                    <form method="POST" action="{{ route('expenses.import.store') }}" enctype="multipart/form-data" class="space-y-4 border-t border-orange-100 pt-6">
                        @csrf
                        <div>
                            <label for="file" class="temple-label">Upload Excel / CSV file *</label>
                            <input id="file" name="file" type="file" accept=".xlsx,.xls,.csv"
                                class="temple-input cursor-pointer file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-red-100 file:text-red-800 file:font-semibold file:text-sm"
                                required />
                            <p class="mt-1 text-xs text-stone-500">Supported: .xlsx, .xls, .csv (max 10 MB)</p>
                            <x-input-error :messages="$errors->get('file')" class="mt-2" />
                        </div>
                        <button type="submit" class="temple-btn bg-gradient-to-r from-red-600 to-red-700 text-white hover:from-red-700 hover:to-red-800">
                            Import All Rows
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
