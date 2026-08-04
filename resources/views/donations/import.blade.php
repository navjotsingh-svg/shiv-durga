<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Bulk Import Donations') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-flash-messages />

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-6">
                <div class="rounded-md bg-blue-50 border border-blue-200 p-4 text-sm text-blue-900">
                    <p class="font-semibold mb-1">How to bulk import</p>
                    <ol class="list-decimal list-inside space-y-1">
                        <li>Download the Excel template below</li>
                        <li>Fill in your donation rows (delete sample rows or replace them)</li>
                        <li>Upload the completed file — all valid rows import at once</li>
                    </ol>
                </div>

                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Excel column format</h3>
                    <p class="text-sm text-gray-600 mb-3">
                        First row must contain these exact headers:
                    </p>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm border border-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    @foreach (['Book/Receipt No', 'Date', 'Donor Name', 'Phone Number', 'Flat No.', 'Mode', 'Amount', 'Reference No.', 'Donation Amount With', 'Amount Given To Treasurer', 'Collection By', 'Remarks'] as $heading)
                                        <th class="px-3 py-2 border border-gray-200 text-left whitespace-nowrap">{{ $heading }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div class="mt-4 text-sm text-gray-600 space-y-1">
                        <p><strong>Required:</strong> Book/Receipt No, Date, Donor Name, Amount</p>
                        <p><strong>Date formats:</strong> dd-mm-yyyy, dd/mm/yyyy, or Excel date</p>
                        <p><strong>Amount Given To Treasurer:</strong> Yes or No only</p>
                        <p><strong>Duplicate Book/Receipt No</strong> in file or database will be skipped with an error message</p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('donations.template') }}"
                        class="inline-flex items-center px-4 py-2 bg-gray-800 text-white text-sm font-semibold rounded-md hover:bg-gray-900">
                        Download Excel Template
                    </a>
                    <a href="{{ route('donations.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded-md hover:bg-gray-300">
                        Back to Donations
                    </a>
                </div>

                <form method="POST" action="{{ route('donations.import.store') }}" enctype="multipart/form-data" class="space-y-4 border-t pt-6">
                    @csrf
                    <div>
                        <x-input-label for="file" value="Upload Excel / CSV file *" />
                        <input id="file" name="file" type="file" accept=".xlsx,.xls,.csv"
                            class="mt-1 block w-full text-sm text-gray-700 border border-gray-300 rounded-md p-2 cursor-pointer focus:border-orange-500 focus:ring-orange-500"
                            required />
                        <p class="mt-1 text-xs text-gray-500">Supported: .xlsx, .xls, .csv (max 10 MB)</p>
                        <x-input-error :messages="$errors->get('file')" class="mt-2" />
                    </div>
                    <x-primary-button>Import All Rows</x-primary-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
