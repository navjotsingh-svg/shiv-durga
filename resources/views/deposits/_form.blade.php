@php
    $deposit = $deposit ?? null;
@endphp

<div class="space-y-6">
    <div class="temple-form-section">
        <div class="temple-form-section-title">
            <span class="temple-form-section-icon">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </span>
            Cash Deposit Details
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="deposit_date" class="temple-label">Deposit Date *</label>
                <input id="deposit_date" name="deposit_date" type="date" class="temple-input" required autofocus
                    value="{{ old('deposit_date', $deposit?->deposit_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" />
                <x-input-error :messages="$errors->get('deposit_date')" class="mt-2" />
            </div>

            <div>
                <label for="amount" class="temple-label">Amount Deposited (₹) *</label>
                <div class="relative mt-1">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-stone-400 text-sm font-medium">₹</span>
                    <input id="amount" name="amount" type="number" step="0.01" min="0.01" class="temple-input !mt-0 pl-8" required
                        placeholder="0.00"
                        value="{{ old('amount', $deposit?->amount) }}" />
                </div>
                <x-input-error :messages="$errors->get('amount')" class="mt-2" />
            </div>
        </div>
    </div>

    <div class="temple-form-section">
        <div class="temple-form-section-title">
            <span class="temple-form-section-icon">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </span>
            Bank Slip <span class="normal-case font-normal text-stone-400 text-xs">(optional)</span>
        </div>

        <label for="slip_photo" class="temple-file-upload">
            <input id="slip_photo" name="slip_photo" type="file" accept="image/jpeg,image/jpg,image/png,image/webp" />
            <svg class="mx-auto h-10 w-10 text-sky-500 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
            </svg>
            <p class="text-sm font-semibold text-stone-700">Click to upload bank deposit slip</p>
            <p class="mt-1 text-xs text-stone-500">JPG, PNG or WEBP · Max 5 MB</p>
        </label>

        @if ($deposit?->hasSlipPhoto())
            <div class="mt-4 space-y-3">
                <p class="text-sm font-semibold text-stone-700">Current slip photo</p>
                <label class="flex items-center gap-3 p-3 rounded-lg bg-white border border-orange-100 cursor-pointer hover:bg-orange-50/50 max-w-md">
                    <input type="hidden" name="remove_slip_photo" value="0">
                    <input type="checkbox" name="remove_slip_photo" value="1" class="rounded border-orange-300 text-temple-600 focus:ring-temple-500">
                    <img src="{{ $deposit->slipPhotoRoute() }}" alt="Deposit slip" class="h-16 w-16 rounded-lg object-cover border border-orange-100">
                    <span class="text-sm text-stone-600">Remove current slip photo</span>
                </label>
            </div>
        @endif

        <x-input-error :messages="$errors->get('slip_photo')" class="mt-2" />
    </div>

    <div class="temple-form-section">
        <div>
            <label for="remarks" class="temple-label">Remarks <span class="normal-case font-normal text-stone-400">(optional)</span></label>
            <textarea id="remarks" name="remarks" rows="3" class="temple-input"
                placeholder="e.g. Cash deposited at SBI branch...">{{ old('remarks', $deposit?->remarks) }}</textarea>
            <x-input-error :messages="$errors->get('remarks')" class="mt-2" />
        </div>
    </div>
</div>
