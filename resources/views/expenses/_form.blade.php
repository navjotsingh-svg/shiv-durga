@php
    $expense = $expense ?? null;
    $initialMode = old('entry_mode', ($expense && $expense->hasItemizedDetails()) ? 'items' : 'simple');
    $initialItems = old('expense_items', $expense?->formItems() ?? [['particular' => '', 'amount' => '']]);
@endphp

<div
    class="space-y-6"
    x-data="expenseForm({
        mode: @js($initialMode),
        items: @js($initialItems),
        isPaid: @js((bool) old('is_paid', $expense?->is_paid ?? false)),
    })"
>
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

            <div>
                <label for="festival" class="temple-label">Event <span class="normal-case font-normal text-stone-400">(optional)</span></label>
                <select id="festival" name="festival" class="temple-input">
                    <option value="" @selected(! old('festival', $expense?->festival))>— None —</option>
                    @foreach ($festivals as $key => $label)
                        <option value="{{ $key }}" @selected(old('festival', $expense?->festival) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('festival')" class="mt-2" />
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
            <div class="flex flex-wrap gap-2">
                <button type="button" @click="switchToSimple()"
                    class="px-4 py-2 rounded-lg text-sm font-semibold border transition"
                    :class="mode === 'simple' ? 'bg-temple-600 text-white border-temple-600' : 'bg-white text-stone-700 border-orange-200 hover:bg-orange-50'">
                    Single Entry
                </button>
                <button type="button" @click="switchToItems()"
                    class="px-4 py-2 rounded-lg text-sm font-semibold border transition"
                    :class="mode === 'items' ? 'bg-temple-600 text-white border-temple-600' : 'bg-white text-stone-700 border-orange-200 hover:bg-orange-50'">
                    Item-wise Breakdown
                </button>
            </div>

            <input type="hidden" name="entry_mode" :value="mode">

            <div x-show="mode === 'simple'" x-cloak class="space-y-5">
                <div>
                    <label for="particular" class="temple-label">Particular *</label>
                    <input id="particular" name="particular" type="text" class="temple-input"
                        placeholder="Describe the expense..."
                        :required="mode === 'simple'"
                        value="{{ old('particular', $expense?->particular) }}" />
                    <x-input-error :messages="$errors->get('particular')" class="mt-2" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="amount" class="temple-label">Amount (₹) *</label>
                        <div class="relative mt-1">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-stone-400 text-sm font-medium">₹</span>
                            <input id="amount" name="amount" type="number" step="0.01" min="0.01" class="temple-input !mt-0 pl-8"
                                placeholder="0.00"
                                :required="mode === 'simple'"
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

            <div x-show="mode === 'items'" x-cloak class="space-y-4">
                <div class="rounded-xl border border-orange-100 overflow-hidden">
                    <div class="grid grid-cols-12 gap-3 px-4 py-3 bg-orange-50/80 text-xs font-bold uppercase tracking-wide text-stone-600">
                        <div class="col-span-7">Item / Particular</div>
                        <div class="col-span-4 text-right">Amount (₹)</div>
                        <div class="col-span-1"></div>
                    </div>

                    <template x-for="(item, index) in items" :key="index">
                        <div class="grid grid-cols-12 gap-3 px-4 py-3 border-t border-orange-50 items-center">
                            <div class="col-span-7">
                                <input type="text" class="temple-input !mt-0"
                                    :name="`expense_items[${index}][particular]`"
                                    x-model="item.particular"
                                    placeholder="e.g. Almond, Oil, Fruits"
                                    :required="mode === 'items'" />
                            </div>
                            <div class="col-span-4">
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-stone-400 text-sm">₹</span>
                                    <input type="number" step="0.01" min="0.01" class="temple-input !mt-0 pl-8 text-right"
                                        :name="`expense_items[${index}][amount]`"
                                        x-model="item.amount"
                                        placeholder="0.00"
                                        :required="mode === 'items'" />
                                </div>
                            </div>
                            <div class="col-span-1 text-right">
                                <button type="button" @click="removeItem(index)"
                                    class="p-2 rounded-lg text-red-600 hover:bg-red-50"
                                    :disabled="items.length === 1"
                                    :class="items.length === 1 ? 'opacity-30 cursor-not-allowed' : ''"
                                    title="Remove item">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </div>
                    </template>

                    <div class="flex items-center justify-between px-4 py-3 border-t border-orange-100 bg-stone-50/80">
                        <button type="button" @click="addItem()" class="inline-flex items-center gap-1 text-sm font-semibold text-temple-700 hover:text-temple-900">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Add Item
                        </button>
                        <div class="text-right">
                            <p class="text-xs font-semibold uppercase tracking-wide text-stone-500">Total Amount</p>
                            <p class="text-xl font-bold text-red-700" x-text="`₹${formatCurrency(total)}`"></p>
                        </div>
                    </div>
                </div>

                <x-input-error :messages="$errors->get('expense_items')" class="mt-2" />
                <x-input-error :messages="$errors->get('expense_items.*.particular')" class="mt-2" />
                <x-input-error :messages="$errors->get('expense_items.*.amount')" class="mt-2" />
                <x-input-error :messages="$errors->get('amount')" class="mt-2" />

                <div>
                    <label for="bill_date_items" class="temple-label">Bill Date <span class="normal-case font-normal text-stone-400">(optional)</span></label>
                    <input id="bill_date_items" name="bill_date" type="date" class="temple-input"
                        value="{{ old('bill_date', $expense?->bill_date?->format('Y-m-d')) }}" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 items-end">
                <div class="flex items-center gap-3 p-4 rounded-lg border border-orange-100 bg-white">
                    <input type="hidden" name="is_paid" value="0">
                    <input id="is_paid" name="is_paid" type="checkbox" value="1"
                        class="h-5 w-5 rounded border-orange-300 text-temple-600 focus:ring-temple-500"
                        x-model="isPaid" />
                    <label for="is_paid" class="text-sm font-semibold text-stone-800 cursor-pointer">
                        Mark as Paid
                    </label>
                </div>

                <div>
                    <label for="payment_method" class="temple-label">
                        Payment Mode
                        <span x-show="isPaid" class="text-red-600">*</span>
                        <span x-show="!isPaid" class="normal-case font-normal text-stone-400">(optional)</span>
                    </label>
                    <input id="payment_method" name="payment_method" type="text" list="expense-payment-modes" class="temple-input"
                        placeholder="Cash, UPI, Cheque..."
                        :required="isPaid"
                        value="{{ old('payment_method', $expense?->payment_method) }}" />
                    <datalist id="expense-payment-modes">
                        @foreach (config('temple.payment_methods') as $label)
                            <option value="{{ $label }}"></option>
                        @endforeach
                    </datalist>
                    <x-input-error :messages="$errors->get('payment_method')" class="mt-2" />
                </div>
            </div>
            <x-input-error :messages="$errors->get('is_paid')" class="mt-2" />

            <div>
                <label for="remarks" class="temple-label">Remarks <span class="normal-case font-normal text-stone-400">(optional)</span></label>
                <textarea id="remarks" name="remarks" rows="3" class="temple-input"
                    placeholder="Any additional notes...">{{ old('remarks', $expense?->remarks) }}</textarea>
                <x-input-error :messages="$errors->get('remarks')" class="mt-2" />
            </div>
        </div>
    </div>

    <div class="temple-form-section">
        <div class="temple-form-section-title">
            <span class="temple-form-section-icon">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </span>
            Bill Photos <span class="normal-case font-normal text-stone-400 text-xs">(optional, up to 10)</span>
        </div>

        <label for="bill_photos" class="temple-file-upload">
            <input id="bill_photos" name="bill_photos[]" type="file" accept="image/jpeg,image/jpg,image/png,image/webp" multiple />
            <svg class="mx-auto h-10 w-10 text-temple-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
            </svg>
            <p class="text-sm font-semibold text-stone-700">Click to upload bill photos</p>
            <p class="mt-1 text-xs text-stone-500">Select one or more · JPG, PNG or WEBP · Max 5 MB each</p>
        </label>

        @if ($expense?->hasBillPhotos())
            <div class="mt-4 space-y-3">
                <p class="text-sm font-semibold text-stone-700">Current bill photos</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach ($expense->billPhotosList() as $index => $photo)
                        <label class="flex items-center gap-3 p-3 rounded-lg bg-white border border-orange-100 cursor-pointer hover:bg-orange-50/50">
                            <input type="checkbox" name="remove_bill_photos[]" value="{{ $photo }}" class="rounded border-orange-300 text-temple-600 focus:ring-temple-500">
                            <img src="{{ $expense->billPhotoRoute($photo) }}" alt="Bill photo {{ $index + 1 }}" class="h-16 w-16 rounded-lg object-cover border border-orange-100">
                            <span class="text-sm text-stone-600">Remove photo {{ $index + 1 }}</span>
                        </label>
                    @endforeach
                </div>
                <p class="text-xs text-stone-500">Check photos to remove, then upload new ones below if needed.</p>
            </div>
        @endif

        <x-input-error :messages="$errors->get('bill_photos')" class="mt-2" />
        <x-input-error :messages="$errors->get('bill_photos.*')" class="mt-2" />
    </div>
</div>
