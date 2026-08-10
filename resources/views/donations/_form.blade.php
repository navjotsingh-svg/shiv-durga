@php
    $donation = $donation ?? null;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <x-input-label for="book_receipt_number" value="Book/Receipt No *" />
        <x-text-input id="book_receipt_number" name="book_receipt_number" type="text" class="mt-1 block w-full"
            :value="old('book_receipt_number', $donation?->book_receipt_number ?? 'SDM/')" required autofocus
            placeholder="e.g. SDM/101" />
        <x-input-error :messages="$errors->get('book_receipt_number')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="donation_date" value="Date *" />
        <x-text-input id="donation_date" name="donation_date" type="date" class="mt-1 block w-full"
            :value="old('donation_date', $donation?->donation_date?->format('Y-m-d') ?? now()->format('Y-m-d'))" required />
        <x-input-error :messages="$errors->get('donation_date')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="festival" value="Event" />
        <select id="festival" name="festival" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500">
            <option value="" @selected(! old('festival', $donation?->festival))>— None —</option>
            @foreach ($festivals as $key => $label)
                <option value="{{ $key }}" @selected(old('festival', $donation?->festival) === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('festival')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="donor_name" value="Donor Name *" />
        <x-text-input id="donor_name" name="donor_name" type="text" class="mt-1 block w-full"
            :value="old('donor_name', $donation?->donor_name)" required />
        <x-input-error :messages="$errors->get('donor_name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="phone" value="Phone Number" />
        <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full"
            :value="old('phone', $donation?->phone)" />
        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="flat_no" value="Flat No." />
        <x-text-input id="flat_no" name="flat_no" type="text" class="mt-1 block w-full"
            :value="old('flat_no', $donation?->flat_no)" />
        <x-input-error :messages="$errors->get('flat_no')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="payment_method" value="Mode *" />
        <select id="payment_method" name="payment_method" required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500">
            <option value="" disabled @selected(! old('payment_method', $donation?->payment_method))>Select mode</option>
            @foreach (config('temple.payment_methods') as $label)
                <option value="{{ $label }}" @selected(old('payment_method', $donation?->payment_method ?? 'Cash') === $label)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('payment_method')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="amount" value="Amount (₹) *" />
        <x-text-input id="amount" name="amount" type="number" step="0.01" min="0.01" class="mt-1 block w-full"
            :value="old('amount', $donation?->amount)" required />
        <x-input-error :messages="$errors->get('amount')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="reference_number" value="Reference No." />
        <x-text-input id="reference_number" name="reference_number" type="text" class="mt-1 block w-full"
            :value="old('reference_number', $donation?->reference_number)" />
        <x-input-error :messages="$errors->get('reference_number')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="donation_amount_with" value="Donation Amount With" />
        <x-text-input id="donation_amount_with" name="donation_amount_with" type="text" class="mt-1 block w-full"
            :value="old('donation_amount_with', $donation?->donation_amount_with)" />
        <x-input-error :messages="$errors->get('donation_amount_with')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="amount_given_to_treasurer" value="Amount Given To Treasurer" />
        <select id="amount_given_to_treasurer" name="amount_given_to_treasurer"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500">
            <option value="">Select</option>
            <option value="Yes" @selected(old('amount_given_to_treasurer', $donation?->amount_given_to_treasurer) === 'Yes')>Yes</option>
            <option value="No" @selected(old('amount_given_to_treasurer', $donation?->amount_given_to_treasurer) === 'No')>No</option>
        </select>
        <x-input-error :messages="$errors->get('amount_given_to_treasurer')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="collection_by" value="Collection By" />
        <x-text-input id="collection_by" name="collection_by" type="text" class="mt-1 block w-full"
            :value="old('collection_by', $donation?->collection_by)" />
        <x-input-error :messages="$errors->get('collection_by')" class="mt-2" />
    </div>

    <div class="md:col-span-2 lg:col-span-3">
        <x-input-label for="remarks" value="Remarks" />
        <textarea id="remarks" name="remarks" rows="3"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500">{{ old('remarks', $donation?->remarks) }}</textarea>
        <x-input-error :messages="$errors->get('remarks')" class="mt-2" />
    </div>
</div>
