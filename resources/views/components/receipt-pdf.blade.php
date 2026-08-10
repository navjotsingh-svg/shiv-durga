@props(['donation', 'label' => 'PDF'])

<a href="{{ app_route('donations.receipt', $donation) }}"
    {{ $attributes->merge(['class' => 'temple-action-link text-red-700 hover:bg-red-50 inline-flex items-center gap-1']) }}
    title="Download donation receipt PDF">
    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
    </svg>
    <span>{{ $label }}</span>
</a>
