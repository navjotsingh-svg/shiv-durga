<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Edit Donation') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('donations.update', $donation) }}">
                    @csrf @method('PUT')
                    @include('donations._form', ['donation' => $donation])
                    <div class="flex items-center justify-end gap-3 mt-6">
                        <a href="{{ route('donations.index') }}" class="text-gray-600 hover:text-gray-800">Cancel</a>
                        <x-primary-button>Update Donation</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
