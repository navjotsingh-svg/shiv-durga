<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-temple-600 mb-1">Master Data</p>
                <h2 class="text-2xl font-bold text-stone-800 leading-tight">{{ __('Events') }}</h2>
                <p class="text-sm text-stone-500 mt-1">Manage events like Diwali, Holi — link donations and expenses to each event.</p>
            </div>
            <a href="{{ route('festivals.create') }}" class="temple-btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Event
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-flash-messages />

            <div class="temple-card">
                <div class="temple-card-body space-y-6">
                    <div class="temple-filter-panel">
                        <form method="GET">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-end">
                                <div>
                                    <label for="search" class="temple-label">Search</label>
                                    <input id="search" name="search" type="text" class="temple-input"
                                        value="{{ request('search') }}" placeholder="Event name..." />
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    <button type="submit" class="temple-btn-muted">Filter</button>
                                    <a href="{{ route('festivals.index') }}" class="temple-btn-secondary">Reset</a>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="temple-table-wrap">
                        <table class="temple-table">
                            <thead>
                                <tr>
                                    <th>Event Name</th>
                                    <th class="is-right">Donations</th>
                                    <th class="is-right">Expenses</th>
                                    <th class="is-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($festivals as $row)
                                    @php $festival = $row['festival']; @endphp
                                    <tr>
                                        <td class="font-semibold text-temple-800">{{ $festival->label }}</td>
                                        <td class="text-right">
                                            @if ($row['donations_count'] > 0)
                                                <a href="{{ route('donations.index', ['festival' => $festival->key]) }}" class="text-temple-700 font-semibold hover:underline">
                                                    {{ $row['donations_count'] }}
                                                </a>
                                            @else
                                                <span class="text-stone-400">0</span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            @if ($row['expenses_count'] > 0)
                                                <a href="{{ route('expenses.index', ['festival' => $festival->key]) }}" class="text-temple-700 font-semibold hover:underline">
                                                    {{ $row['expenses_count'] }}
                                                </a>
                                            @else
                                                <span class="text-stone-400">0</span>
                                            @endif
                                        </td>
                                        <td class="text-right whitespace-nowrap">
                                            <div class="inline-flex gap-1">
                                                <a href="{{ route('festivals.edit', $festival) }}" class="temple-action-link text-sky-700 hover:bg-sky-50">Edit</a>
                                                @if (! $festival->isInUse())
                                                    <form action="{{ route('festivals.destroy', $festival) }}" method="POST" class="inline"
                                                        onsubmit="return confirm('Delete this event?')">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="temple-action-link text-red-600 hover:bg-red-50">Delete</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-16 text-center text-stone-500">No events found. Add Diwali, Holi, etc.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
