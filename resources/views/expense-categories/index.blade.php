<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-temple-600 mb-1">Master Data</p>
                <h2 class="text-2xl font-bold text-stone-800 leading-tight">{{ __('Categories') }}</h2>
                <p class="text-sm text-stone-500 mt-1">Manage expense categories like Pooja Supplies, Maintenance, Utilities.</p>
            </div>
            <a href="{{ route('expense-categories.create') }}" class="temple-btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Category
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
                                        value="{{ request('search') }}" placeholder="Category name..." />
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    <button type="submit" class="temple-btn-muted">Filter</button>
                                    <a href="{{ route('expense-categories.index') }}" class="temple-btn-secondary">Reset</a>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="inline-flex items-center gap-2 rounded-full bg-red-50 border border-red-200 px-4 py-2 text-sm font-semibold text-red-800">
                        Total Expenses: {{ format_inr($grandExpensesTotal) }}
                    </div>

                    <div class="temple-table-wrap">
                        <table class="temple-table">
                            <thead>
                                <tr>
                                    <th>Category Name</th>
                                    <th class="is-right">Expenses</th>
                                    <th class="is-right">Total Amount</th>
                                    <th class="is-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($categories as $row)
                                    @php $category = $row['category']; @endphp
                                    <tr>
                                        <td class="font-semibold text-temple-800">{{ $category->label }}</td>
                                        <td class="text-right">
                                            @if ($row['expenses_count'] > 0)
                                                <a href="{{ route('expenses.index', ['category' => $category->key]) }}" class="text-temple-700 font-semibold hover:underline">
                                                    {{ $row['expenses_count'] }}
                                                </a>
                                            @else
                                                <span class="text-stone-400">0</span>
                                            @endif
                                        </td>
                                        <td class="text-right font-semibold text-red-700 whitespace-nowrap">
                                            {{ format_inr($row['expenses_total']) }}
                                        </td>
                                        <td class="text-right whitespace-nowrap">
                                            <div class="inline-flex gap-1">
                                                <a href="{{ route('expense-categories.edit', $category) }}" class="temple-action-link text-sky-700 hover:bg-sky-50">Edit</a>
                                                @if (! $category->isInUse())
                                                    <form action="{{ route('expense-categories.destroy', $category) }}" method="POST" class="inline"
                                                        onsubmit="return confirm('Delete this category?')">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="temple-action-link text-red-600 hover:bg-red-50">Delete</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-16 text-center text-stone-500">No categories found.</td>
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
