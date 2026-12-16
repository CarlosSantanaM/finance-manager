@php
    $transaction ??= null;
    $selectedType = old('type', $transaction?->type?->value ?? 'expense');
    $selectedCategory = old('category_id', $transaction?->category_id);
    $categoryOptions = $categories->map(fn ($c) => ['id' => $c->id, 'name' => __($c->name), 'type' => $c->type->value])->values();
    $selectClass = 'mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm';
@endphp

<div class="space-y-6 max-w-lg"
     x-data="{ type: @js($selectedType), category: @js($selectedCategory), categories: @js($categoryOptions) }">
    <div>
        <x-input-label for="type" :value="__('Type')" />
        <select id="type" name="type" x-model="type" @change="category = ''" class="{{ $selectClass }}">
            @foreach (App\Enums\TransactionType::cases() as $type)
                <option value="{{ $type->value }}">{{ $type->label() }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('type')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="account_id" :value="__('Account')" />
        <select id="account_id" name="account_id" class="{{ $selectClass }}" required>
            <option value="">{{ __('Select an account') }}</option>
            @foreach ($accounts as $account)
                <option value="{{ $account->id }}" @selected((string) old('account_id', $transaction?->account_id) === (string) $account->id)>{{ __($account->name) }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('account_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="category_id" :value="__('Category')" />
        <select id="category_id" name="category_id" x-model="category" class="{{ $selectClass }}" required>
            <option value="">{{ __('Select a category') }}</option>
            <template x-for="c in categories.filter(c => c.type === type)" :key="c.id">
                <option :value="c.id" x-text="c.name" :selected="String(c.id) === String(category)"></option>
            </template>
        </select>
        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <x-input-label for="amount" :value="__('Amount')" />
            <x-text-input id="amount" name="amount" type="number" step="0.01" min="0.01" class="mt-1 block w-full" :value="old('amount', $transaction?->amount)" required />
            <x-input-error :messages="$errors->get('amount')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="date" :value="__('Date')" />
            <x-text-input id="date" name="date" type="date" class="mt-1 block w-full" :value="old('date', ($transaction?->date ?? now())->toDateString())" required />
            <x-input-error :messages="$errors->get('date')" class="mt-2" />
        </div>
    </div>

    <div>
        <x-input-label for="description" :value="__('Description')" />
        <x-text-input id="description" name="description" type="text" class="mt-1 block w-full" :value="old('description', $transaction?->description ? __($transaction->description) : null)" />
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>

    <div class="flex items-center gap-3">
        <x-primary-button>{{ __('Save') }}</x-primary-button>
        <a href="{{ route('transactions.index') }}" class="text-sm text-gray-600 hover:underline">{{ __('Cancel') }}</a>
    </div>
</div>
