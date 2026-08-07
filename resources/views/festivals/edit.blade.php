<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('festivals.index') }}" class="inline-flex items-center gap-1 text-sm text-temple-600 hover:text-temple-800 font-medium mb-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    Back to Events
                </a>
                <p class="text-xs font-semibold uppercase tracking-widest text-temple-600 mb-1">Edit Event</p>
                <h2 class="text-2xl font-bold text-stone-800 leading-tight">{{ $festival->label }}</h2>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-flash-messages />

            <div class="temple-card">
                <div class="temple-card-body">
                    <form method="POST" action="{{ route('festivals.update', $festival) }}">
                        @csrf
                        @method('PUT')
                        @include('festivals._form', ['festival' => $festival])

                        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3 mt-8 pt-6 border-t border-orange-100">
                            <a href="{{ route('festivals.index') }}" class="temple-btn-secondary w-full sm:w-auto justify-center">Cancel</a>
                            <button type="submit" class="temple-btn-primary w-full sm:w-auto justify-center">Update Event</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
