@php
    $expense = $expense ?? null;
@endphp

<div class="space-y-6">
    <div class="temple-form-section">
        <div class="temple-form-section-title">
            <span class="temple-form-section-icon">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </span>
            Voucher Details
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <div class="sm:col-span-2 lg:col-span-1">
                <label for="voucher_number" class="temple-label">Voucher Number *</label>
                <input id="voucher_number" name="voucher_number" type="text" class="temple-input" required autofocus
                    placeholder="e.g. VCH-0001"
                    value="{{ old('voucher_number', $expense?->voucher_number) }}" />
                <x-input-error :messages="$errors->get('voucher_number')" class="mt-2" />
            </div>

            <div>
                <label for="expense_date" class="temple-label">Date *</label>
                <input id="expense_date" name="expense_date" type="date" class="temple-input" required
                    value="{{ old('expense_date', $expense?->expense_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" />
                <x-input-error :messages="$errors->get('expense_date')" class="mt-2" />
            </div>

            <div>
                <label for="category" class="temple-label">Category *</label>
                <select id="category" name="category" class="temple-input" required>
                    <option value="" disabled @selected(! old('category', $expense?->category))>Select category</option>
                    @foreach ($expenseCategories as $key => $label)
                        <option value="{{ $key }}" @selected(old('category', $expense?->category) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('category')" class="mt-2" />
            </div>
        </div>
    </div>

    <div class="temple-form-section">
        <div class="temple-form-section-title">
            <span class="temple-form-section-icon">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg>
            </span>
            Expense Information
        </div>

        <div class="space-y-5">
            <div>
                <label for="particular" class="temple-label">Particular *</label>
                <input id="particular" name="particular" type="text" class="temple-input" required
                    placeholder="Describe the expense..."
                    value="{{ old('particular', $expense?->particular) }}" />
                <x-input-error :messages="$errors->get('particular')" class="mt-2" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="amount" class="temple-label">Amount (₹) *</label>
                    <div class="relative mt-1">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-stone-400 text-sm font-medium">₹</span>
                        <input id="amount" name="amount" type="number" step="0.01" min="0.01" class="temple-input !mt-0 pl-8" required
                            placeholder="0.00"
                            value="{{ old('amount', $expense?->amount) }}" />
                    </div>
                    <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                </div>

                <div>
                    <label for="bill_date" class="temple-label">Bill Date <span class="normal-case font-normal text-stone-400">(optional)</span></label>
                    <input id="bill_date" name="bill_date" type="date" class="temple-input"
                        value="{{ old('bill_date', $expense?->bill_date?->format('Y-m-d')) }}" />
                    <x-input-error :messages="$errors->get('bill_date')" class="mt-2" />
                </div>
            </div>
        </div>
    </div>

    <div class="temple-form-section">
        <div class="temple-form-section-title">
            <span class="temple-form-section-icon">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </span>
            Bill Photo <span class="normal-case font-normal text-stone-400 text-xs">(optional)</span>
        </div>

        <label for="bill_photo" class="temple-file-upload">
            <input id="bill_photo" name="bill_photo" type="file" accept="image/jpeg,image/jpg,image/png,image/webp" />
            <svg class="mx-auto h-10 w-10 text-temple-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
            </svg>
            <p class="text-sm font-semibold text-stone-700">Click to upload bill photo</p>
            <p class="mt-1 text-xs text-stone-500">JPG, PNG or WEBP · Max 5 MB</p>
        </label>

        @if ($expense?->bill_photo)
            <div class="mt-4 flex items-center gap-4 p-4 rounded-lg bg-white border border-orange-100">
                <img src="{{ $expense->bill_photo_url }}" alt="Current bill" class="h-20 w-20 rounded-lg object-cover border border-orange-100 shadow-sm">
                <div>
                    <p class="text-sm font-semibold text-stone-700">Current bill photo</p>
                    <a href="{{ $expense->bill_photo_url }}" target="_blank" class="text-sm text-temple-700 hover:underline mt-1 inline-block">View full size</a>
                </div>
            </div>
        @endif

        <x-input-error :messages="$errors->get('bill_photo')" class="mt-2" />
    </div>
</div>
