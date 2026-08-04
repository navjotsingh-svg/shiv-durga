<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Record Donation') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('donations.store') }}">
                    @csrf
                    @include('donations._form')
                    <div class="flex items-center justify-end gap-3 mt-6">
                        <a href="{{ route('donations.index') }}" class="text-gray-600 hover:text-gray-800">Cancel</a>
                        <x-primary-button>Save Donation</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
