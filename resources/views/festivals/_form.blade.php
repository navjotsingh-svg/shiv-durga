@php
    $festival = $festival ?? null;
@endphp

<div class="space-y-5">
    <div>
        <label for="label" class="temple-label">Event Name *</label>
        <input id="label" name="label" type="text" class="temple-input" required autofocus
            placeholder="e.g. Diwali, Holi, Navratri"
            value="{{ old('label', $festival?->label) }}" />
        <p class="mt-1 text-xs text-stone-500">This name will appear when recording donations and expenses.</p>
        <x-input-error :messages="$errors->get('label')" class="mt-2" />
    </div>
</div>
